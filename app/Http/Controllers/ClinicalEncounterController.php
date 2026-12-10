<?php

namespace App\Http\Controllers;

use App\Models\ClinicalEncounter;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ClinicalEncounterController extends Controller
{
    /**
     * Display clinical encounters.
     */
    public function index()
    {
        abort_unless(Auth::user()->hasPermission('clinical.view'), 403);

        $encounters = ClinicalEncounter::with([
            'patient',
            'attendingUser',
        ])
            ->latest('encounter_date')
            ->paginate(15);

        return view('clinical.encounters.index', compact('encounters'));
    }

    /**
     * Display consultation registration form.
     */
    public function create()
    {
        abort_unless(
            Auth::user()->hasPermission('consultations.create'),
            403
        );

        $patients = Patient::where('status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return view('clinical.encounters.create', compact('patients'));
    }

    /**
     * Automatically create a consultation draft after patient selection.
     */
    
/**
 * Create a new consultation draft or recover an existing one.
 */
public function createDraft(Request $request)
{
    abort_unless(
        Auth::user()->hasPermission('consultations.create'),
        403
    );

    $validated = $request->validate([
        'patient_id' => 'required|integer|exists:patients,id',
        'encounter_date' => 'nullable|date',
        'encounter_type' => 'nullable|in:outpatient,emergency,inpatient,follow_up,other',
    ]);

    $patient = Patient::where('status', 'active')
        ->findOrFail($validated['patient_id']);

    $encounter = DB::transaction(function () use ($validated, $patient) {

        // Recover an unfinished consultation belonging to this staff member.
        $existing = ClinicalEncounter::where(
            'patient_id',
            $patient->id
        )
            ->where('attending_user_id', Auth::id())
            ->whereIn('status', ['open', 'in_progress'])
            ->lockForUpdate()
            ->latest('id')
            ->first();

        if ($existing) {
            return $existing;
        }

        // Create a new draft only when no unfinished one exists.
        $encounterNumber = 'FMCBKD-ENC-'
            . now()->format('YmdHis')
            . '-'
            . Str::upper(Str::random(5));

        return ClinicalEncounter::create([
            'patient_id' => $patient->id,
            'attending_user_id' => Auth::id(),
            'encounter_number' => $encounterNumber,
            'encounter_date' => $validated['encounter_date'] ?? now(),
            'encounter_type' => $validated['encounter_type'] ?? 'outpatient',
            'status' => 'open',
        ]);
    });

    return response()->json([
        'success' => true,
        'message' => 'Consultation draft is ready.',
        'encounter_id' => $encounter->id,
        'encounter_number' => $encounter->encounter_number,
        'existing_draft' => $encounter->wasRecentlyCreated === false,
        'encounter' => [
            'encounter_date' => $encounter->encounter_date->format('Y-m-d\TH:i'),
            'encounter_type' => $encounter->encounter_type,
            'department_name' => $encounter->department_name,
            'consultation_location' => $encounter->consultation_location,
            'chief_complaint' => $encounter->chief_complaint,
        ],
        'redirect_url' => route('clinical.encounters.show', $encounter),
    ], 200);
}


    /**
     * Automatically save changes to an existing consultation draft.
     */
    public function autosaveDraft(Request $request, ClinicalEncounter $encounter)
    {
        abort_unless(
            Auth::user()->hasPermission('consultations.update'),
            403
        );

        // Only the staff member who opened this draft can autosave it.
        abort_unless(
            (int) $encounter->attending_user_id === (int) Auth::id(),
            403,
            'You are not authorised to edit this consultation.'
        );

        abort_unless(
            in_array($encounter->status, ['open', 'in_progress']),
            403,
            'This consultation is no longer editable.'
        );

        $validated = $request->validate([
            'encounter_date' => 'sometimes|required|date',
            'encounter_type' => 'sometimes|required|in:outpatient,emergency,inpatient,follow_up,other',
            'chief_complaint' => 'sometimes|nullable|string|max:5000',
            'department_name' => 'sometimes|nullable|string|max:255',
            'consultation_location' => 'sometimes|nullable|string|max:255',
        ]);

        if (!empty($validated)) {
            $encounter->update($validated);
        }

        return response()->json([
            'success' => true,
            'message' => 'Consultation saved successfully.',
            'saved_at' => now()->format('H:i:s'),
        ]);
    }


/**
 * Automatically save clinical assessment documentation.
 */
public function autosaveAssessment(
    Request $request,
    ClinicalEncounter $encounter
) {
    $user = Auth::user();

    // Only authorised clinical staff can update assessments.
    abort_unless(
        $user->hasPermission('consultations.update'),
        403,
        'You are not authorised to update clinical assessments.'
    );

    // Only the attending professional can edit this encounter.
    abort_unless(
        (int) $encounter->attending_user_id === (int) $user->id,
        403,
        'You are not authorised to edit this consultation.'
    );

    // Completed and cancelled encounters cannot be edited.
    abort_unless(
        in_array($encounter->status, ['open', 'in_progress']),
        403,
        'This consultation is no longer editable.'
    );

    $validated = $request->validate([
        'history_of_present_illness' => 'sometimes|nullable|string|max:10000',
        'relevant_medical_history' => 'sometimes|nullable|string|max:10000',
        'clinical_examination' => 'sometimes|nullable|string|max:10000',
        'assessment' => 'sometimes|nullable|string|max:10000',
    ]);

    if (!empty($validated)) {
        $encounter->update($validated);
    }

    return response()->json([
        'success' => true,
        'message' => 'Clinical assessment saved successfully.',
        'saved_at' => now()->format('H:i:s'),
    ]);
}

    /**
     * Save a new clinical encounter using the traditional form submission.
     */
    public function store(Request $request)
    {
        abort_unless(
            Auth::user()->hasPermission('consultations.create'),
            403
        );

        $validated = $request->validate([
            'patient_id' => 'required|integer|exists:patients,id',
            'encounter_date' => 'required|date',
            'encounter_type' => 'required|in:outpatient,emergency,inpatient,follow_up,other',
            'chief_complaint' => 'nullable|string|max:5000',
            'department_name' => 'nullable|string|max:255',
            'consultation_location' => 'nullable|string|max:255',
        ]);

        $patient = Patient::where('status', 'active')
            ->findOrFail($validated['patient_id']);

        $encounter = DB::transaction(function () use ($validated, $patient) {

            $encounterNumber = 'FMCBKD-ENC-'
                . now()->format('YmdHis')
                . '-'
                . Str::upper(Str::random(5));

            return ClinicalEncounter::create([
                'patient_id' => $patient->id,
                'attending_user_id' => Auth::id(),
                'encounter_number' => $encounterNumber,
                'encounter_date' => $validated['encounter_date'],
                'encounter_type' => $validated['encounter_type'],
                'status' => 'open',
                'chief_complaint' => $validated['chief_complaint'] ?? null,
                'department_name' => $validated['department_name'] ?? null,
                'consultation_location' => $validated['consultation_location'] ?? null,
            ]);
        });

        return redirect()
            ->route('clinical.encounters.show', $encounter)
            ->with('success', 'Clinical encounter opened successfully.');
    }

    /**
     * Display clinical encounter and authorized records.
     */
    public function show(ClinicalEncounter $encounter)
    {
        $user = Auth::user();

        abort_unless($user->hasPermission('clinical.view'), 403);

        $encounter->load([
            'patient',
            'attendingUser',
            'completedBy',
        ]);

        if ($user->hasPermission('clinical.vitals.view')) {
            $encounter->load('vitalSigns.recordedBy');
        }

        if ($user->hasPermission('clinical.diagnoses.view')) {
            $encounter->load('diagnoses.diagnosedBy');
        }

        if ($user->hasPermission('clinical.treatment.view')) {
            $encounter->load('treatmentPlans.prescribedBy');
        }

        if ($user->hasPermission('clinical.notes.view')) {

            $notesQuery = $encounter->notes()
                ->with('author')
                ->latest('recorded_at');

            if (!$user->hasPermission('clinical.notes.confidential.view')) {
                $notesQuery->where('is_confidential', false);
            }

            $encounter->setRelation('notes', $notesQuery->get());

        } else {
            $encounter->setRelation('notes', collect());
        }

        return view('clinical.encounters.show', compact('encounter'));
    }

    /**
     * Complete a clinical encounter.
     */
    public function complete(ClinicalEncounter $encounter)
    {
        abort_unless(
            Auth::user()->hasPermission('clinical.encounters.complete'),
            403
        );

        if (!in_array($encounter->status, ['open', 'in_progress'])) {
            return back()->with(
                'error',
                'This encounter cannot be completed in its current status.'
            );
        }

        $encounter->update([
            'status' => 'completed',
            'completed_at' => now(),
            'completed_by' => Auth::id(),
        ]);

        return back()->with(
            'success',
            'Clinical encounter completed successfully.'
        );
    }
}
