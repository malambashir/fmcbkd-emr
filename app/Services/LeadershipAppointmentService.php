<?php

namespace App\Services;

use App\Models\User;
use App\Models\Department;
use App\Models\Unit;
use App\Models\DepartmentLeadership;
use App\Models\UnitLeadership;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class LeadershipAppointmentService
{
    /**
     * Appoint a Head of Department.
     */
    public function appointHod(
        int $userId,
        int $departmentId,
        string $startDate,
        ?string $endDate,
        ?int $appointedBy
    ): DepartmentLeadership {

        return DB::transaction(function () use (
            $userId,
            $departmentId,
            $startDate,
            $endDate,
            $appointedBy
        ) {

            $user = User::findOrFail($userId);

            $department = Department::whereKey($departmentId)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$department->is_active) {
                throw ValidationException::withMessages([
                    'department_id' => 'This department is inactive.',
                ]);
            }

            // Staff must belong to the department.
            $assigned = $user->departments()
                ->where('departments.id', $departmentId)
                ->exists();

            if (!$assigned) {
                throw ValidationException::withMessages([
                    'user_id' => 'The staff member must be assigned to this department before appointment.',
                ]);
            }

            // Check appointment dates.
            $this->validateDates($startDate, $endDate);

            // Only one active HOD per department.
            $existing = DepartmentLeadership::where(
                'department_id',
                $departmentId
            )
                ->where('status', 'active')
                ->exists();

            if ($existing) {
                throw ValidationException::withMessages([
                    'department_id' => 'This department already has an active Head of Department.',
                ]);
            }

            return DepartmentLeadership::create([
                'user_id' => $userId,
                'department_id' => $departmentId,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
                'appointed_by' => $appointedBy,
            ]);
        });
    }

    /**
     * Appoint a Head of Unit.
     */
    public function appointUnitHead(
        int $userId,
        int $unitId,
        string $startDate,
        ?string $endDate,
        ?int $appointedBy
    ): UnitLeadership {

        return DB::transaction(function () use (
            $userId,
            $unitId,
            $startDate,
            $endDate,
            $appointedBy
        ) {

            $user = User::findOrFail($userId);

            $unit = Unit::with('department')
                ->whereKey($unitId)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$unit->is_active || !$unit->department->is_active) {
                throw ValidationException::withMessages([
                    'unit_id' => 'The unit or its department is inactive.',
                ]);
            }

            // Staff must belong to this unit.
            $assigned = $user->units()
                ->where('units.id', $unitId)
                ->exists();

            if (!$assigned) {
                throw ValidationException::withMessages([
                    'user_id' => 'The staff member must be assigned to this unit before appointment.',
                ]);
            }

            $this->validateDates($startDate, $endDate);

            // Only one active Unit Head per unit.
            $existing = UnitLeadership::where('unit_id', $unitId)
                ->where('status', 'active')
                ->exists();

            if ($existing) {
                throw ValidationException::withMessages([
                    'unit_id' => 'This unit already has an active Head of Unit.',
                ]);
            }

            return UnitLeadership::create([
                'user_id' => $userId,
                'unit_id' => $unitId,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => 'active',
                'appointed_by' => $appointedBy,
            ]);
        });
    }

    /**
     * End an HOD appointment without deleting its history.
     */
    public function endHod(
        int $appointmentId,
        string $endDate
    ): DepartmentLeadership {

        return DB::transaction(function () use (
            $appointmentId,
            $endDate
        ) {

            $appointment = DepartmentLeadership::whereKey($appointmentId)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validateEndDate(
                $appointment->start_date->format('Y-m-d'),
                $endDate
            );

            $appointment->update([
                'end_date' => $endDate,
                'status' => 'completed',
            ]);

            return $appointment->fresh();
        });
    }

    /**
     * End a Unit Head appointment without deleting its history.
     */
    public function endUnitHead(
        int $appointmentId,
        string $endDate
    ): UnitLeadership {

        return DB::transaction(function () use (
            $appointmentId,
            $endDate
        ) {

            $appointment = UnitLeadership::whereKey($appointmentId)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validateEndDate(
                $appointment->start_date->format('Y-m-d'),
                $endDate
            );

            $appointment->update([
                'end_date' => $endDate,
                'status' => 'completed',
            ]);

            return $appointment->fresh();
        });
    }

    /**
     * Validate appointment dates.
     */
    private function validateDates(
        string $startDate,
        ?string $endDate
    ): void {

        try {
            $start = Carbon::parse($startDate)->startOfDay();

            if ($endDate !== null) {
                $end = Carbon::parse($endDate)->startOfDay();

                if ($end->lt($start)) {
                    throw ValidationException::withMessages([
                        'end_date' => 'The appointment end date cannot be earlier than the start date.',
                    ]);
                }
            }
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'start_date' => 'Please provide valid appointment dates.',
            ]);
        }
    }

    private function validateEndDate(
        string $startDate,
        string $endDate
    ): void {

        try {
            if (Carbon::parse($endDate)->lt(Carbon::parse($startDate))) {
                throw ValidationException::withMessages([
                    'end_date' => 'The end date cannot be earlier than the appointment start date.',
                ]);
            }
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'end_date' => 'Please provide a valid end date.',
            ]);
        }
    }
}
