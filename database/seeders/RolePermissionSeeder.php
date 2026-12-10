<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $assignments = [

            // Super Administrator: all permissions
            'super-administrator' => 'ALL',

            // System Administrator
            'system-administrator' => [
                'users.view',
                'users.create',
                'users.update',
                'users.deactivate',
                'users.assign-roles',
                'departments.view',
                'departments.manage',
                'permissions.manage',
                'settings.manage',
                'audit.view',

                // Appointment Management
                'appointments.view',
                'appointments.create',
                'appointments.update',
                'appointments.confirm',
                'appointments.cancel',
                'appointments.checkin',
                'appointments.manage_availability',
                'appointments.reports',
                'appointments.settings.manage',
            ],

            // Medical Records Officer
            'medical-records-officer' => [
                'patients.view',
                'patients.create',
                'patients.update',
                'patients.history.view',

                // Appointment Management
                'appointments.view',
                'appointments.create',
                'appointments.update',
                'appointments.confirm',
            ],

            // Doctor
            'doctor' => [
                'patients.view',
                'patients.history.view',
                'clinical.view',
                'consultations.create',
                'consultations.update',
                'clinical.encounters.complete',
                'clinical.vitals.view',
                'clinical.vitals.record',
                'clinical.vitals.update',
                'diagnoses.create',
                'clinical.diagnoses.view',
                'clinical.diagnoses.update',
                'clinical.treatment.view',
                'clinical.treatment.create',
                'clinical.treatment.update',
                'clinical.notes.view',
                'clinical.notes.create',
                'clinical.notes.update',
                'prescriptions.create',

                // Appointment Management
                'appointments.view',
                'appointments.create',
                'appointments.manage_availability',
            ],

            // Nurse
            'nurse' => [
                'patients.view',
                'patients.history.view',
                'clinical.view',
                'clinical.vitals.view',
                'clinical.vitals.record',
                'clinical.vitals.update',
                'clinical.notes.create',
                'nursing.view',
                'nursing.create',
                'nursing.update',

                // Appointment Management
                'appointments.view',
                'appointments.checkin',
            ],

            // Laboratory Personnel
            'laboratory-personnel' => [
                'patients.view',
                'laboratory.requests.view',
                'laboratory.results.enter',
            ],

            // Pharmacist
            'pharmacist' => [
                'patients.view',
                'pharmacy.prescriptions.view',
                'pharmacy.dispense',
                'pharmacy.inventory.manage',
            ],

            // Radiology Personnel
            'radiology-personnel' => [
                'patients.view',
                'radiology.requests.view',
                'radiology.reports.create',
            ],

            // Cashier / Finance Officer
            'cashier-finance-officer' => [
                'patients.view',
                'finance.invoices.view',
                'finance.invoices.create',
                'finance.payments.collect',
                'finance.payments.view',
                'finance.receipts.issue',
            ],

            // Finance Manager
            'finance-manager' => [
                'finance.invoices.view',
                'finance.payments.view',
                'finance.refunds.approve',
                'finance.prices.manage',
                'finance.reports.view',
            ],

            // Hospital Management
            'hospital-management' => [
                'management.reports.view',
                'departments.view',

                // Appointment Management
                'appointments.view',
                'appointments.reports',
            ],
        ];

        foreach ($assignments as $roleSlug => $permissionSlugs) {

            $role = DB::table('roles')
                ->where('slug', $roleSlug)
                ->first();

            if (!$role) {
                $this->command->warn(
                    "Role not found: {$roleSlug}"
                );

                continue;
            }

            if ($permissionSlugs === 'ALL') {
                $permissions = DB::table('permissions')
                    ->pluck('id')
                    ->all();
            } else {
                $permissions = DB::table('permissions')
                    ->whereIn('slug', $permissionSlugs)
                    ->pluck('id')
                    ->all();
            }

            foreach ($permissions as $permissionId) {

                DB::table('permission_role')->updateOrInsert(
                    [
                        'role_id' => $role->id,
                        'permission_id' => $permissionId,
                    ],
                    []
                );
            }

            $this->command->info(
                "Permissions assigned to: {$roleSlug}"
            );
        }
    }
}
