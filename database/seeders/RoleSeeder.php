<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Super Administrator',
                'slug' => 'super-administrator',
                'description' => 'Highest-level system administration and security oversight.',
            ],
            [
                'name' => 'System Administrator',
                'slug' => 'system-administrator',
                'description' => 'Manages user accounts and system configuration.',
            ],
            [
                'name' => 'Medical Records Officer',
                'slug' => 'medical-records-officer',
                'description' => 'Manages patient registration and demographic records.',
            ],
            [
                'name' => 'Doctor',
                'slug' => 'doctor',
                'description' => 'Manages authorized clinical consultations and records.',
            ],
            [
                'name' => 'Nurse',
                'slug' => 'nurse',
                'description' => 'Manages authorized nursing documentation.',
            ],
            [
                'name' => 'Laboratory Personnel',
                'slug' => 'laboratory-personnel',
                'description' => 'Manages laboratory investigations and results.',
            ],
            [
                'name' => 'Pharmacist',
                'slug' => 'pharmacist',
                'description' => 'Manages prescriptions and medicine dispensing.',
            ],
            [
                'name' => 'Radiology Personnel',
                'slug' => 'radiology-personnel',
                'description' => 'Manages radiology requests and reports.',
            ],
            [
                'name' => 'Cashier / Finance Officer',
                'slug' => 'cashier-finance-officer',
                'description' => 'Generates invoices and records patient payments.',
            ],
            [
                'name' => 'Finance Manager',
                'slug' => 'finance-manager',
                'description' => 'Supervises financial transactions and reports.',
            ],
            [
                'name' => 'Hospital Management',
                'slug' => 'hospital-management',
                'description' => 'Views authorized management reports.',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                array_merge($role, [
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
