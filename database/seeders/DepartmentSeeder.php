<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Medical Records',
                'code' => 'MRD',
                'description' => 'Patient registration and medical records management.',
            ],
            [
                'name' => 'Administration',
                'code' => 'ADM',
                'description' => 'Hospital administrative operations.',
            ],
            [
                'name' => 'General Outpatient Department',
                'code' => 'GOPD',
                'description' => 'Outpatient clinical services.',
            ],
            [
                'name' => 'Nursing Services',
                'code' => 'NS',
                'description' => 'Nursing and patient care services.',
            ],
            [
                'name' => 'Laboratory',
                'code' => 'LAB',
                'description' => 'Laboratory investigations and diagnostic services.',
            ],
            [
                'name' => 'Pharmacy',
                'code' => 'PHA',
                'description' => 'Pharmaceutical services and medication dispensing.',
            ],
            [
                'name' => 'Radiology',
                'code' => 'RAD',
                'description' => 'Medical imaging and radiology services.',
            ],
            [
                'name' => 'Finance',
                'code' => 'FIN',
                'description' => 'Patient billing, payments and financial reporting.',
            ],
            [
                'name' => 'Medical Services',
                'code' => 'MED',
                'description' => 'Clinical and medical services coordination.',
            ],
            [
                'name' => 'Information and Communication Technology',
                'code' => 'ICT',
                'description' => 'EMR technical support and system administration.',
            ],
        ];

        foreach ($departments as $department) {
            DB::table('departments')->updateOrInsert(
                ['code' => $department['code']],
                array_merge($department, [
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
