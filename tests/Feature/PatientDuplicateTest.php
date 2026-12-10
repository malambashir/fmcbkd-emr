<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Patient;
use App\Models\PatientDuplicateReview;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PatientDuplicateTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * Create an approved and active staff user
     * with the specified permissions.
     */
    private function createStaff(array $permissions): User
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'is_active' => true,
            'approval_status' => 'approved',
        ]);

        $role = Role::create([
            'name' => 'Test Role ' . $user->id,
            'slug' => 'test-role-' . $user->id,
            'is_active' => true,
        ]);

        $permissionIds = [];

        foreach (array_unique($permissions) as $permissionSlug) {
            $permission = Permission::firstOrCreate(
                ['slug' => $permissionSlug],
                [
                    'name' => $permissionSlug,
                    'module' => 'patients',
                ]
            );

            $permissionIds[] = $permission->id;
        }

        $role->permissions()->sync($permissionIds);

        $user->roles()->attach($role->id);

        return $user;
    }

    /**
     * Standard patient registration information.
     */
    private function patientData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Amina',
            'middle_name' => 'Sani',
            'last_name' => 'Ibrahim',
            'date_of_birth' => '1990-05-15',
            'sex' => 'female',
            'marital_status' => 'married',
            'occupation' => 'Teacher',
            'nationality' => 'Nigerian',
            'phone' => '08070000111',
            'alternate_phone' => '08070000112',
            'email' => 'amina@example.com',
            'residential_address' => 'Birnin Kudu',
            'state' => 'Jigawa',
            'lga' => 'Birnin Kudu',

            'next_of_kin' => [
                [
                    'full_name' => 'Sani Ibrahim',
                    'relationship' => 'Husband',
                    'phone' => '08070000113',
                    'alternate_phone' => '',
                    'address' => 'Birnin Kudu',
                ],
            ],
        ], $overrides);
    }

    /**
     * Create an existing patient for duplicate testing.
     */
    private function createExistingPatient(
        User $registeredBy,
        array $overrides = []
    ): Patient {
        $data = array_merge([
            'first_name' => 'Amina',
            'middle_name' => 'Sani',
            'last_name' => 'Ibrahim',
            'date_of_birth' => '1990-05-15',
            'sex' => 'female',
            'nationality' => 'Nigerian',
            'phone' => '08070000111',
            'status' => 'active',
            'registered_by' => $registeredBy->id,
        ], $overrides);

        $patient = Patient::create($data);

        $patient->forceFill([
            'hospital_number' => 'FMCBKD-' .
                str_pad((string) $patient->id, 6, '0', STR_PAD_LEFT),
        ])->save();

        return $patient;
    }

    /**
     * Test 1:
     * An authorised registration officer can register a new patient.
     */
    public function test_authorised_officer_can_register_new_patient(): void
    {
        $officer = $this->createStaff([
            'patients.create',
            'patients.view',
        ]);

        $response = $this->actingAs($officer)
            ->post(route('patients.store'), $this->patientData());

        $response->assertRedirect();

        $this->assertDatabaseHas('patients', [
            'first_name' => 'Amina',
            'last_name' => 'Ibrahim',
            'phone' => '08070000111',
        ]);

        $patient = Patient::where(
            'phone',
            '08070000111'
        )->firstOrFail();

        $this->assertNotEmpty($patient->hospital_number);

        $this->assertDatabaseHas('patient_next_of_kin', [
            'patient_id' => $patient->id,
            'full_name' => 'Sani Ibrahim',
        ]);
    }

    /**
     * Test 2:
     * A possible duplicate creates a pending review,
     * not another patient.
     */
    public function test_possible_duplicate_creates_pending_review(): void
    {
        $officer = $this->createStaff([
            'patients.create',
            'patients.view',
        ]);

        $existingPatient = $this->createExistingPatient($officer);

        $data = $this->patientData([
            'phone' => '(080) 700-00111',
        ]);

        $response = $this->actingAs($officer)
            ->post(route('patients.store'), $data);

        $response->assertRedirect();

        $this->assertDatabaseCount('patients', 1);

        $this->assertDatabaseHas('patient_duplicate_reviews', [
            'matched_patient_id' => $existingPatient->id,
            'requested_by' => $officer->id,
            'status' => 'pending',
        ]);
    }

    /**
     * Test 3:
     * An officer cannot approve their own duplicate submission.
     */
    public function test_officer_cannot_approve_own_duplicate_submission(): void
    {
        $officer = $this->createStaff([
            'patients.create',
            'patients.view',
            'patients.duplicate.approve',
        ]);

        $this->createExistingPatient($officer);

        $this->actingAs($officer)
            ->post(
                route('patients.store'),
                $this->patientData()
            );

        $review = PatientDuplicateReview::where(
            'requested_by',
            $officer->id
        )->firstOrFail();

        $this->actingAs($officer)
            ->patch(
                route('patients.duplicate-reviews.approve', $review),
                [
                    'review_reason' =>
                        'This is a test approval reason.',
                ]
            );

        $this->assertDatabaseHas('patient_duplicate_reviews', [
            'id' => $review->id,
            'status' => 'pending',
            'reviewed_by' => null,
        ]);

        $this->assertNull($review->fresh()->created_patient_id);
    }

    /**
     * Test 4:
     * A staff member without duplicate approval permission
     * cannot approve a duplicate review.
     */
    public function test_unauthorised_officer_cannot_approve_duplicate(): void
    {
        $requester = $this->createStaff([
            'patients.create',
            'patients.view',
        ]);

        $this->createExistingPatient($requester);

        $this->actingAs($requester)
            ->post(
                route('patients.store'),
                $this->patientData()
            );

        $review = PatientDuplicateReview::where(
            'requested_by',
            $requester->id
        )->firstOrFail();

        $unauthorisedOfficer = $this->createStaff([
            'patients.view',
        ]);

        $response = $this->actingAs($unauthorisedOfficer)
            ->patch(
                route('patients.duplicate-reviews.approve', $review),
                [
                    'review_reason' =>
                        'This officer is not authorised.',
                ]
            );

        $response->assertForbidden();

        $this->assertDatabaseHas('patient_duplicate_reviews', [
            'id' => $review->id,
            'status' => 'pending',
        ]);
    }

    /**
     * Test 5:
     * An authorised independent reviewer can approve a review
     * when no additional duplicate candidates are found.
     */
    public function test_authorised_reviewer_can_approve_duplicate_review(): void
    {
        $requester = $this->createStaff([
            'patients.create',
            'patients.view',
        ]);

        $existingPatient = $this->createExistingPatient($requester);

        $this->actingAs($requester)
            ->post(
                route('patients.store'),
                $this->patientData()
            );

        $review = PatientDuplicateReview::where(
            'requested_by',
            $requester->id
        )->firstOrFail();

        $reviewer = $this->createStaff([
            'patients.view',
            'patients.duplicate.approve',
        ]);

        $response = $this->actingAs($reviewer)
            ->patch(
                route('patients.duplicate-reviews.approve', $review),
                [
                    'review_reason' =>
                        'The existing candidate was checked and confirmed to be a different person.',
                ]
            );

        $response->assertRedirect();

        $review->refresh();

        $this->assertSame('approved', $review->status);

        $this->assertSame($reviewer->id, $review->reviewed_by);

        $this->assertNotNull($review->created_patient_id);

        $this->assertDatabaseHas('patients', [
            'id' => $review->created_patient_id,
            'first_name' => 'Amina',
            'last_name' => 'Ibrahim',
        ]);

        $this->assertDatabaseHas('patient_duplicate_audits', [
            'review_id' => $review->id,
            'action' => 'approved',
            'performed_by' => $reviewer->id,
        ]);

        $this->assertDatabaseHas('patients', [
            'id' => $existingPatient->id,
        ]);
    }
}
