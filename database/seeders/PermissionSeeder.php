<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // User Management
            ['name' => 'View Users', 'slug' => 'users.view', 'module' => 'users'],
            ['name' => 'Create Users', 'slug' => 'users.create', 'module' => 'users'],
            ['name' => 'Update Users', 'slug' => 'users.update', 'module' => 'users'],
            ['name' => 'Deactivate Users', 'slug' => 'users.deactivate', 'module' => 'users'],
            ['name' => 'Assign Roles', 'slug' => 'users.assign-roles', 'module' => 'users'],

            // Patient Management
            ['name' => 'View Patients', 'slug' => 'patients.view', 'module' => 'patients'],
            ['name' => 'Register Patients', 'slug' => 'patients.create', 'module' => 'patients'],
            ['name' => 'Update Patients', 'slug' => 'patients.update', 'module' => 'patients'],
            ['name' => 'View Patient History', 'slug' => 'patients.history.view', 'module' => 'patients'],

            // Clinical Encounters
            ['name' => 'View Clinical Records', 'slug' => 'clinical.view', 'module' => 'clinical'],
            ['name' => 'Create Consultations', 'slug' => 'consultations.create', 'module' => 'clinical'],
            ['name' => 'Update Consultations', 'slug' => 'consultations.update', 'module' => 'clinical'],
            ['name' => 'Complete Consultations', 'slug' => 'clinical.encounters.complete', 'module' => 'clinical'],

            // Vital Signs
            ['name' => 'View Vital Signs', 'slug' => 'clinical.vitals.view', 'module' => 'clinical'],
            ['name' => 'Record Vital Signs', 'slug' => 'clinical.vitals.record', 'module' => 'clinical'],
            ['name' => 'Update Vital Signs', 'slug' => 'clinical.vitals.update', 'module' => 'clinical'],

            // Diagnoses
            ['name' => 'Record Diagnoses', 'slug' => 'diagnoses.create', 'module' => 'clinical'],
            ['name' => 'Update Diagnoses', 'slug' => 'clinical.diagnoses.update', 'module' => 'clinical'],
            ['name' => 'View Diagnoses', 'slug' => 'clinical.diagnoses.view', 'module' => 'clinical'],

            // Treatment Plans
            ['name' => 'View Treatment Plans', 'slug' => 'clinical.treatment.view', 'module' => 'clinical'],
            ['name' => 'Create Treatment Plans', 'slug' => 'clinical.treatment.create', 'module' => 'clinical'],
            ['name' => 'Update Treatment Plans', 'slug' => 'clinical.treatment.update', 'module' => 'clinical'],

            // Clinical Notes
            ['name' => 'View Clinical Notes', 'slug' => 'clinical.notes.view', 'module' => 'clinical'],
            ['name' => 'Create Clinical Notes', 'slug' => 'clinical.notes.create', 'module' => 'clinical'],
            ['name' => 'Update Clinical Notes', 'slug' => 'clinical.notes.update', 'module' => 'clinical'],
            ['name' => 'View Confidential Clinical Notes', 'slug' => 'clinical.notes.confidential.view', 'module' => 'clinical'],

            // Prescriptions
            ['name' => 'Prescribe Medication', 'slug' => 'prescriptions.create', 'module' => 'clinical'],

            // Nursing
            ['name' => 'View Nursing Records', 'slug' => 'nursing.view', 'module' => 'nursing'],
            ['name' => 'Create Nursing Records', 'slug' => 'nursing.create', 'module' => 'nursing'],
            ['name' => 'Update Nursing Records', 'slug' => 'nursing.update', 'module' => 'nursing'],

            // Laboratory
            ['name' => 'View Laboratory Requests', 'slug' => 'laboratory.requests.view', 'module' => 'laboratory'],
            ['name' => 'Create Laboratory Requests', 'slug' => 'laboratory.requests.create', 'module' => 'laboratory'],
            ['name' => 'Enter Laboratory Results', 'slug' => 'laboratory.results.enter', 'module' => 'laboratory'],
            ['name' => 'Approve Laboratory Results', 'slug' => 'laboratory.results.approve', 'module' => 'laboratory'],

            // Pharmacy
            ['name' => 'View Prescriptions', 'slug' => 'pharmacy.prescriptions.view', 'module' => 'pharmacy'],
            ['name' => 'Dispense Medication', 'slug' => 'pharmacy.dispense', 'module' => 'pharmacy'],
            ['name' => 'Manage Drug Inventory', 'slug' => 'pharmacy.inventory.manage', 'module' => 'pharmacy'],

            // Radiology
            ['name' => 'View Radiology Requests', 'slug' => 'radiology.requests.view', 'module' => 'radiology'],
            ['name' => 'Create Radiology Reports', 'slug' => 'radiology.reports.create', 'module' => 'radiology'],
            ['name' => 'Approve Radiology Reports', 'slug' => 'radiology.reports.approve', 'module' => 'radiology'],

            // Finance
            ['name' => 'View Invoices', 'slug' => 'finance.invoices.view', 'module' => 'finance'],
            ['name' => 'Create Invoices', 'slug' => 'finance.invoices.create', 'module' => 'finance'],
            ['name' => 'Collect Payments', 'slug' => 'finance.payments.collect', 'module' => 'finance'],
            ['name' => 'View Payments', 'slug' => 'finance.payments.view', 'module' => 'finance'],
            ['name' => 'Issue Receipts', 'slug' => 'finance.receipts.issue', 'module' => 'finance'],
            ['name' => 'Approve Refunds', 'slug' => 'finance.refunds.approve', 'module' => 'finance'],
            ['name' => 'Manage Service Prices', 'slug' => 'finance.prices.manage', 'module' => 'finance'],
            ['name' => 'View Financial Reports', 'slug' => 'finance.reports.view', 'module' => 'finance'],

            // Departments
            ['name' => 'View Departments', 'slug' => 'departments.view', 'module' => 'departments'],
            ['name' => 'Manage Departments', 'slug' => 'departments.manage', 'module' => 'departments'],

            // Security and Audit
            ['name' => 'View Audit Logs', 'slug' => 'audit.view', 'module' => 'security'],
            ['name' => 'Manage Permissions', 'slug' => 'permissions.manage', 'module' => 'security'],
            ['name' => 'Manage System Settings', 'slug' => 'settings.manage', 'module' => 'security'],

            // Management
            ['name' => 'View Management Reports', 'slug' => 'management.reports.view', 'module' => 'management'],
            // Appointment Management
['name' => 'View Appointments', 'slug' => 'appointments.view', 'module' => 'appointments'],
['name' => 'Create Appointments', 'slug' => 'appointments.create', 'module' => 'appointments'],
['name' => 'Update Appointments', 'slug' => 'appointments.update', 'module' => 'appointments'],
['name' => 'Confirm or Reject Appointments', 'slug' => 'appointments.confirm', 'module' => 'appointments'],
['name' => 'Cancel Appointments', 'slug' => 'appointments.cancel', 'module' => 'appointments'],
['name' => 'Check In Patients', 'slug' => 'appointments.checkin', 'module' => 'appointments'],
['name' => 'Manage Doctor Availability', 'slug' => 'appointments.manage_availability', 'module' => 'appointments'],
['name' => 'View Appointment Reports', 'slug' => 'appointments.reports', 'module' => 'appointments'],
['name' => 'Manage Appointment Settings', 'slug' => 'appointments.settings.manage', 'module' => 'appointments'],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['slug' => $permission['slug']],
                array_merge($permission, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
