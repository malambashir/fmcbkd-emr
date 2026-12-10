<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientDuplicateReview;
use App\Models\PatientDuplicateAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    /**
     * Display patient directory.
     */
    public function index(Request $request)
    {
        abort_unless(
            $request->user()->hasPermission('patients.view'),
            403,
            'You are not authorised to view patient records.'
        );

        $search = $request->input('search');

        $patients = Patient::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('hospital_number', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalPatients = Patient::count();

        return view('patients.index', compact(
            'patients',
            'search',
            'totalPatients'
        ));
    }

    /**
     * Display patient registration form.
     */
    public function create(Request $request)
    {
        abort_unless(
            $request->user()->hasPermission('patients.create'),
            403,
            'You are not authorised to register patients.'
        );

        return view('patients.create');
    }

    /**
     * Register patient and next-of-kin information.
     *
     * Possible duplicates are detected and audited.
     * No existing patient is automatically merged or deleted.
     */
   
public function store(Request $request)
{
    abort_unless(
        $request->user()->hasPermission('patients.create'),
        403,
        'You are not authorised to register patients.'
    );

    $validated = $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'middle_name' => ['nullable', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
        'sex' => ['required', 'in:male,female,other,unknown'],
        'marital_status' => ['nullable', 'string', 'max:30'],
        'occupation' => ['nullable', 'string', 'max:100'],
        'nationality' => ['required', 'string', 'max:100'],
        'phone' => ['required', 'string', 'max:30'],
        'alternate_phone' => ['nullable', 'string', 'max:30'],
        'email' => ['nullable', 'email', 'max:255'],
        'residential_address' => ['nullable', 'string'],
        'state' => ['nullable', 'string', 'max:100'],
        'lga' => ['nullable', 'string', 'max:100'],

        'next_of_kin' => ['required', 'array', 'size:1'],
        'next_of_kin.0.full_name' => ['required', 'string', 'max:200'],
        'next_of_kin.0.relationship' => ['required', 'string', 'max:100'],
        'next_of_kin.0.phone' => ['required', 'string', 'max:30'],
        'next_of_kin.0.alternate_phone' => ['nullable', 'string', 'max:30'],
        'next_of_kin.0.address' => ['nullable', 'string'],
    ]);

    $result = DB::transaction(function () use ($validated, $request) {

        // Check for possible existing patients BEFORE creating a new record.
        $duplicates = $this->findPossibleDuplicates($validated);

        /*
         * POSSIBLE DUPLICATE FOUND:
         * Create a pending review only.
         * Do not create a patient or generate a hospital number.
         */
        if ($duplicates->isNotEmpty()) {

            $review = PatientDuplicateReview::create([
                'matched_patient_id' => $duplicates->first()->id,
                'patient_data' => $validated,
                'requested_by' => $request->user()->id,
                'reviewed_by' => null,
                'status' => 'pending',
                'review_reason' => null,
                'created_patient_id' => null,
                'reviewed_at' => null,
            ]);

            // Record that a duplicate review was requested.
            PatientDuplicateAudit::create([
                'review_id' => $review->id,
                'performed_by' => $request->user()->id,
                'action' => 'review_requested',
                'previous_status' => null,
                'new_status' => 'pending',
                'reason' => null,
                'additional_data' => [
                    'matched_patient_ids' => $duplicates->pluck('id')->all(),
                    'decision' => 'Registration paused for officer review.',
                ],
                'performed_at' => now(),
            ]);

            return [
                'type' => 'review',
                'record' => $review,
            ];
        }

        /*
         * NO POSSIBLE DUPLICATE:
         * Proceed with normal patient registration.
         */
        $patientData = $validated;
        $nextOfKin = $patientData['next_of_kin'];

        unset($patientData['next_of_kin']);

        $patientData['registered_by'] = $request->user()->id;
        $patientData['status'] = 'active';

        $patient = Patient::create($patientData);

        // Generate the hospital number only after creating a new patient.
        $patient->hospital_number =
            'FMCBKD-' . str_pad($patient->id, 6, '0', STR_PAD_LEFT);

        $patient->save();

        // Save next-of-kin information.
        foreach ($nextOfKin as $contact) {
            $contact['is_primary'] = true;
            $patient->nextOfKin()->create($contact);
        }

        return [
            'type' => 'patient',
            'record' => $patient,
        ];
    });

    // Redirect possible duplicates to the review page.
    // Return the registration officer to the registration page.
    // The pending review remains available to authorised reviewers.
        if ($result['type'] === 'review') {
            return redirect()
            ->route('patients.create')
            ->with(
            'warning',
            'Registration has been paused because possible duplicate records were found. The request has been submitted for authorised review. No new patient record or hospital number has been created.'
        );
}

    // Redirect successfully registered patients to their profile.
    $patient = $result['record'];

    return redirect()
        ->route('patients.show', $patient)
        ->with(
            'success',
            'Patient registered successfully. Hospital Number: ' .
            $patient->hospital_number
        );
}

    /**
     * Record the officer's decision to use an existing patient.
     *
     * No new patient record is created.
     */

public function selectExistingPatientForReview(
    Request $request,
    PatientDuplicateReview $review,
    Patient $patient
) {
    abort_unless(
        $request->user()->hasPermission('patients.duplicate.approve'),
        403,
        'You are not authorised to resolve duplicate patient reviews.'
    );

    // The officer who submitted the request cannot review it.
    abort_if(
        $request->user()->id === $review->requested_by,
        403,
        'You cannot review a duplicate registration request that you submitted.'
    );

    $selectedPatient = DB::transaction(function () use (
        $request,
        $review,
        $patient
    ) {

        // Lock and reload the review to prevent concurrent decisions.
        $lockedReview = PatientDuplicateReview::whereKey($review->id)
            ->lockForUpdate()
            ->firstOrFail();

        abort_unless(
            $lockedReview->status === 'pending',
            422,
            'This duplicate review has already been resolved.'
        );

        // The selected patient must be the patient matched to this review.
        
// Retrieve the candidate IDs associated with this review.
// Retrieve original and subsequently discovered candidates.
$candidateIds = $this->getDuplicateCandidateIds($lockedReview);

// Only allow a patient who was actually identified as a candidate.
abort_unless(
    $candidateIds->contains((int) $patient->id),
    422,
    'The selected patient is not a candidate in this duplicate review.'
);


        // Reload and lock the existing patient record.
        // Reload and lock the existing active patient record.
        $existingPatient = Patient::whereKey($patient->id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->firstOrFail();

        $decisionReason =
            'Officer confirmed that the submitted person is already registered. The existing patient record was retained.';

        // Resolve the existing review. No new patient is created.
        $lockedReview->update([
            'status' => 'existing_patient_selected',
            'reviewed_by' => $request->user()->id,
            'review_reason' => $decisionReason,
            'created_patient_id' => null,
            'reviewed_at' => now(),
        ]);

        // Record the decision in the duplicate audit history.
        PatientDuplicateAudit::create([
            'review_id' => $lockedReview->id,
            'performed_by' => $request->user()->id,
            'action' => 'existing_patient_selected',
            'previous_status' => 'pending',
            'new_status' => 'existing_patient_selected',
            'reason' => $decisionReason,
            'additional_data' => [
                'decision' => 'existing_patient_selected',
                'selected_patient_id' => $existingPatient->id,
                'hospital_number' => $existingPatient->hospital_number,
                'new_patient_created' => false,
            ],
            'performed_at' => now(),
        ]);

        return $existingPatient;
    });

    return redirect()
        ->route('patients.show', $selectedPatient)
        ->with(
            'success',
            'Existing patient selected successfully. Hospital Number: ' .
            $selectedPatient->hospital_number .
            '. No new patient record was created.'
        );
}

    public function selectExistingPatient(
        Request $request,
        Patient $patient
    ) {
        abort_unless(
            $request->user()->hasPermission('patients.create'),
            403,
            'You are not authorised to register patients.'
        );

        abort_unless(
            $request->user()->hasPermission('patients.view'),
            403,
            'You are not authorised to view patient records.'
        );

        DB::transaction(function () use ($request, $patient) {

            $review = PatientDuplicateReview::create([
                'matched_patient_id' => $patient->id,

                'patient_data' => [
                    'decision' => 'existing_patient_selected',
                    'selected_patient_id' => $patient->id,
                    'hospital_number' => $patient->hospital_number,
                    'first_name' => $patient->first_name,
                    'middle_name' => $patient->middle_name,
                    'last_name' => $patient->last_name,
                    'date_of_birth' => $patient->date_of_birth,
                    'phone' => $patient->phone,
                ],

                'requested_by' => $request->user()->id,
                'reviewed_by' => $request->user()->id,

                'status' => 'existing_patient_selected',

                'review_reason' => null,
                'created_patient_id' => null,
                'reviewed_at' => now(),
            ]);

            PatientDuplicateAudit::create([
                'review_id' => $review->id,
                'performed_by' => $request->user()->id,

                'action' => 'existing_patient_selected',

                'previous_status' => 'pending',
                'new_status' => 'existing_patient_selected',

                'reason' => null,

                'additional_data' => [
                    'decision' =>
                        'Officer identified and selected an existing patient record.',

                    'selected_patient_id' => $patient->id,
                    'hospital_number' => $patient->hospital_number,
                ],

                'performed_at' => now(),
            ]);
        });

        return redirect()
            ->route('patients.show', $patient)
            ->with(
                'success',
                'Existing patient record selected successfully. Hospital Number: ' .
                $patient->hospital_number
            );
    }

    /**
     * Display patient profile.
     */
    public function show(Request $request, Patient $patient)
    {
        abort_unless(
            $request->user()->hasPermission('patients.view'),
            403,
            'You are not authorised to view patient records.'
        );

        $patient->load([
            'registeredBy',
            'nextOfKin'
        ]);

        return view('patients.show', compact('patient'));
    }

    /**
     * Display patient editing form.
     */
    public function edit(Request $request, Patient $patient)
    {
        abort_unless(
            $request->user()->hasPermission('patients.update'),
            403,
            'You are not authorised to update patient records.'
        );

        $patient->load('nextOfKin');

        return view('patients.edit', compact('patient'));
    }

    /**
     * Update patient biodata and next-of-kin information.
     */
    public function update(Request $request, Patient $patient)
    {
        abort_unless(
            $request->user()->hasPermission('patients.update'),
            403,
            'You are not authorised to update patient records.'
        );

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => [
                'nullable',
                'date',
                'before_or_equal:today'
            ],
            'sex' => ['required', 'in:male,female,other,unknown'],
            'marital_status' => ['nullable', 'string', 'max:30'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'nationality' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/[0-9]/'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'residential_address' => ['nullable', 'string'],
            'state' => ['nullable', 'string', 'max:100'],
            'lga' => ['nullable', 'string', 'max:100'],

            'next_of_kin' => ['required', 'array', 'size:1'],
            'next_of_kin.0.full_name' => [
                'required', 'string', 'max:200'
            ],
            'next_of_kin.0.relationship' => [
                'required', 'string', 'max:100'
            ],
            'next_of_kin.0.phone' => [
                'required', 'string', 'max:30'
            ],
            'next_of_kin.0.alternate_phone' => [
                'nullable', 'string', 'max:30'
            ],
            'next_of_kin.0.address' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $patient) {

            $nextOfKinData = $validated['next_of_kin'][0];

            unset($validated['next_of_kin']);

            $patient->update($validated);

            $existingKin = $patient->nextOfKin()
                ->where('is_primary', true)
                ->first();

            if (!$existingKin) {
                $existingKin = $patient->nextOfKin()->first();
            }

            if ($existingKin) {
                $existingKin->update($nextOfKinData);
            } else {
                $nextOfKinData['is_primary'] = true;

                $patient->nextOfKin()->create($nextOfKinData);
            }
        });

        return redirect()
            ->route('patients.show', $patient)
            ->with(
                'success',
                'Patient and next-of-kin information updated successfully.'
            );
    }

    /**
     * Display duplicate registration records.
     */
    public function duplicateReviews(Request $request)
    {
        abort_unless(
            $request->user()->hasPermission('patients.duplicate.approve'),
            403,
            'You are not authorised to review duplicate registrations.'
        );

        $reviews = PatientDuplicateReview::with([
            'matchedPatient',
            'requestedBy',
            'reviewedBy',
        ])
            ->latest()
            ->paginate(15);

        return view(
            'patients.duplicate-reviews.index',
            compact('reviews')
        );
    }

    /**
 * Retrieve all candidate patient IDs associated with a review.
 *
 * Includes original candidates and candidates discovered
 * during subsequent approval checks.
 */
private function getDuplicateCandidateIds(
    PatientDuplicateReview $review
) {
    $candidateIds = collect([$review->matched_patient_id]);

    $audits = $review->audits()
        ->whereIn('action', [
            'review_requested',
            'additional_candidates_detected',
        ])
        ->get();

    foreach ($audits as $audit) {
        $ids = $audit->additional_data['matched_patient_ids'] ?? [];

        $candidateIds = $candidateIds->merge($ids);
    }

    return $candidateIds
        ->filter()
        ->map(fn ($id) => (int) $id)
        ->unique()
        ->values();
}
    /**
     * Display details of a duplicate registration record.
     */
    
public function showDuplicateReview(
    Request $request,
    PatientDuplicateReview $review
) {
    abort_unless(
        $request->user()->hasPermission('patients.duplicate.approve'),
        403,
        'You are not authorised to review duplicate registrations.'
    );

    $review->load([
        'matchedPatient.nextOfKin',
        'requestedBy',
        'reviewedBy',
        'audits.performedBy',
    ]);

    // Retrieve the candidate IDs recorded when the review was created.
    // Retrieve original and subsequently discovered candidates.
    $candidateIds = $this->getDuplicateCandidateIds($review);

    // Retrieve all candidates, including soft-deleted records for comparison.
    $matchedPatients = Patient::withTrashed()
        ->whereIn('id', $candidateIds)
        ->get()
        ->sortBy(function ($patient) use ($candidateIds) {
            return $candidateIds->search($patient->id);
        })
        ->values();

    return view(
        'patients.duplicate-reviews.show',
        compact('review', 'matchedPatients')
    );
}
    /**
     * Approve a pending duplicate registration request.
     *
     * Creates the patient record from the submitted registration data.
     */
    
/**
 * Approve a pending duplicate registration request.
 *
 * Performs a final duplicate check before creating a patient.
 */
public function approveDuplicate(
    Request $request,
    PatientDuplicateReview $review
) {
    abort_unless(
        $request->user()->hasPermission('patients.duplicate.approve'),
        403,
        'You are not authorised to approve duplicate registrations.'
    );

    if ($review->status !== 'pending') {
        return back()->with(
            'error',
            'This request has already been reviewed.'
        );
    }

    if ($review->requested_by === $request->user()->id) {
        return back()->with(
            'error',
            'You cannot approve a duplicate registration request that you submitted.'
        );
    }

    $validated = $request->validate([
        'review_reason' => [
            'required',
            'string',
            'min:10',
            'max:2000'
        ],
    ]);

    $result = DB::transaction(function () use (
        $review,
        $request,
        $validated
    ) {

        $lockedReview = PatientDuplicateReview::whereKey($review->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($lockedReview->status !== 'pending') {
            abort(409, 'This request has already been reviewed.');
        }

        if ($lockedReview->requested_by === $request->user()->id) {
            abort(403, 'You cannot approve your own request.');
        }

        // Retrieve candidates already presented for review.
        $existingCandidateIds = $this->getDuplicateCandidateIds(
            $lockedReview
        );

        // Retrieve the submitted registration information.
        $data = $lockedReview->patient_data;

        // Perform the final duplicate check.
        $newCandidates = $this->findPossibleDuplicates(
            $data,
            $existingCandidateIds->all()
        );

        /*
         * NEW CANDIDATES FOUND:
         * Record them in a separate audit entry.
         * Keep the review pending.
         * Do not create a patient or hospital number.
         */
        if ($newCandidates->isNotEmpty()) {

            PatientDuplicateAudit::create([
                'review_id' => $lockedReview->id,
                'performed_by' => $request->user()->id,
                'action' => 'additional_candidates_detected',
                'previous_status' => 'pending',
                'new_status' => 'pending',
                'reason' => 'Additional possible matching patient records were discovered during the final approval check.',
                'additional_data' => [
                    'matched_patient_ids' => $newCandidates->pluck('id')->all(),
                    'discovered_count' => $newCandidates->count(),
                    'decision' => 'Approval paused pending review of additional candidates.',
                ],
                'performed_at' => now(),
            ]);

            return [
                'type' => 'new_candidates',
            ];
        }

        // No additional candidates: proceed with registration.
        $nextOfKin = $data['next_of_kin'] ?? [];

        unset($data['next_of_kin']);

        $data['registered_by'] = $lockedReview->requested_by;
        $data['status'] = 'active';

        $patient = Patient::create($data);

        // Generate the hospital number only after patient creation.
        $patient->hospital_number =
            'FMCBKD-' . str_pad($patient->id, 6, '0', STR_PAD_LEFT);

        $patient->save();

        foreach ($nextOfKin as $contact) {
            $contact['is_primary'] = true;
            $patient->nextOfKin()->create($contact);
        }

        $previousStatus = $lockedReview->status;

        $lockedReview->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'review_reason' => $validated['review_reason'],
            'created_patient_id' => $patient->id,
            'reviewed_at' => now(),
        ]);

        PatientDuplicateAudit::create([
            'review_id' => $lockedReview->id,
            'performed_by' => $request->user()->id,
            'action' => 'approved',
            'previous_status' => $previousStatus,
            'new_status' => 'approved',
            'reason' => $validated['review_reason'],
            'additional_data' => [
                'created_patient_id' => $patient->id,
                'hospital_number' => $patient->hospital_number,
            ],
            'performed_at' => now(),
        ]);

        return [
            'type' => 'approved',
            'patient' => $patient,
        ];
    });

    // Additional candidates require another officer review.
    if ($result['type'] === 'new_candidates') {
        return redirect()
            ->route('patients.duplicate-reviews.show', $review)
            ->with(
                'warning',
                'Approval has been paused. Additional possible matching patient records were found. Please review the newly identified candidates before making a decision. No new patient record or hospital number was created.'
            );
    }

    return redirect()
        ->route('patients.duplicate-reviews.index')
        ->with(
            'success',
            'Duplicate registration approved and patient record created successfully. Hospital Number: ' .
            $result['patient']->hospital_number
        );
}

    /**
     * Reject a pending duplicate registration request.
     */
    public function rejectDuplicate(
        Request $request,
        PatientDuplicateReview $review
    ) {
        abort_unless(
            $request->user()->hasPermission('patients.duplicate.approve'),
            403,
            'You are not authorised to reject duplicate registrations.'
        );

        if ($review->status !== 'pending') {
            return back()->with(
                'error',
                'This request has already been reviewed.'
            );
        }

        if ($review->requested_by === $request->user()->id) {
            return back()->with(
                'error',
                'You cannot review your own duplicate registration request.'
            );
        }

        $validated = $request->validate([
            'review_reason' => [
                'required',
                'string',
                'min:10',
                'max:2000'
            ],
        ]);

        DB::transaction(function () use (
            $review,
            $request,
            $validated
        ) {

            $lockedReview = PatientDuplicateReview::whereKey($review->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReview->status !== 'pending') {
                abort(409, 'This request has already been reviewed.');
            }

            if ($lockedReview->requested_by === $request->user()->id) {
                abort(403, 'You cannot reject your own request.');
            }

            $previousStatus = $lockedReview->status;

            $lockedReview->update([
                'status' => 'rejected',
                'reviewed_by' => $request->user()->id,
                'review_reason' => $validated['review_reason'],
                'reviewed_at' => now(),
            ]);

            PatientDuplicateAudit::create([
                'review_id' => $lockedReview->id,
                'performed_by' => $request->user()->id,

                'action' => 'rejected',

                'previous_status' => $previousStatus,
                'new_status' => 'rejected',

                'reason' => $validated['review_reason'],

                'performed_at' => now(),
            ]);
        });

        return redirect()
            ->route('patients.duplicate-reviews.index')
            ->with(
                'success',
                'Duplicate registration request rejected successfully.'
            );
    }

    /**
     * Check for possible duplicate patient records.
     *
     * Matches normalized phone numbers OR exact full names
     * with matching date of birth.
     *
     * A phone-only match is a possible candidate, not proof
     * that two records belong to the same patient.
     */
    
/**
 * Check for possible duplicate patient records.
 *
 * Matching conditions:
 * 1. Normalised phone number.
 * 2. Exact first name, last name and date of birth.
 *
 * A match is only a candidate for officer review.
 */
public function checkDuplicate(Request $request)
{
    abort_unless(
        $request->user()->hasPermission('patients.create'),
        403,
        'You are not authorised to register patients.'
    );

    $validated = $request->validate([
        'first_name' => ['required', 'string', 'max:100'],
        'last_name' => ['required', 'string', 'max:100'],
        'date_of_birth' => [
            'nullable',
            'date',
            'before_or_equal:today'
        ],
        'phone' => ['required', 'string', 'max:30', 'regex:/[0-9]/'],
    ]);

    // Use the same matching logic as patient registration.
    $patients = $this->findPossibleDuplicates($validated);

    return response()->json([
        'duplicates_found' => $patients->isNotEmpty(),
        'count' => $patients->count(),
        'patients' => $patients,
    ]);
}

    /**
     * Find high-confidence duplicate patient records.
     *
     * Matching conditions:
     * 1. Exact first name, last name and date of birth.
     * 2. Exact first name, last name and normalized phone.
     *
     * Includes soft-deleted patient records.
     */
    
/**
 * Find possible duplicate patient records.
 *
 * Matching conditions:
 * 1. Exact normalised phone number.
 * 2. Exact first name, last name and date of birth.
 *
 * Phone-only matches are possible candidates, not proof
 * that two records belong to the same person.
 *
 * Includes soft-deleted patient records for review.
 */
private function findPossibleDuplicates(
    array $data,
    array $excludePatientIds = []
)
{
    $firstName = mb_strtolower(
        trim($data['first_name'] ?? '')
    );

    $lastName = mb_strtolower(
        trim($data['last_name'] ?? '')
    );

    $phone = preg_replace(
        '/\D+/',
        '',
        $data['phone'] ?? ''
    );

    $dateOfBirth = $data['date_of_birth'] ?? null;

    /*
     * Safety guard:
     * Never execute a duplicate search without a valid
     * phone number or date of birth.
     */
    if (
    $phone === '' &&
    (
        empty($firstName) ||
        empty($lastName) ||
        empty($dateOfBirth)
    )
) {
    return collect();
}

    return Patient::withTrashed()
        ->where(function ($query) use (
            $firstName,
            $lastName,
            $phone,
            $dateOfBirth
        ) {

            // Condition 1: Normalised phone number.
            if ($phone !== '') {
                $query->whereRaw(
                    "REGEXP_REPLACE(COALESCE(phone, ''), '[^0-9]', '') = ?",
                    [$phone]
                );
            }

            // Condition 2: Exact names and date of birth.
            if (
                !empty($firstName) &&
                !empty($lastName) &&
                !empty($dateOfBirth)
            ) {
                $query->orWhere(function ($nameQuery) use (
                    $firstName,
                    $lastName,
                    $dateOfBirth
                ) {
                    $nameQuery
                        ->whereRaw('LOWER(first_name) = ?', [$firstName])
                        ->whereRaw('LOWER(last_name) = ?', [$lastName])
                        ->whereDate('date_of_birth', $dateOfBirth);
                });
            }
        })
                
        ->when(
            !empty($excludePatientIds),
            function ($query) use ($excludePatientIds) {
                $query->whereNotIn('id', $excludePatientIds);
            }
        )
        ->select([
            'id',
            'hospital_number',
            'first_name',
            'middle_name',
            'last_name',
            'date_of_birth',
            'sex',
            'phone',
            'residential_address',
            'deleted_at',
        ])
        ->orderBy('id')
        ->limit(10)
        ->get();
}

}
