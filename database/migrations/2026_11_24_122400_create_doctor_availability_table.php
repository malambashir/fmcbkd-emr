<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_availability', function (Blueprint $table) {
            $table->id();

            // Doctor's staff account
            $table->foreignId('doctor_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Department and clinic unit
            $table->foreignId('department_id')
                ->constrained('departments')
                ->restrictOnDelete();

            $table->foreignId('unit_id')
                ->nullable()
                ->constrained('units')
                ->restrictOnDelete();

            // Weekly clinic schedule: 0 = Sunday, 6 = Saturday
            $table->unsignedTinyInteger('day_of_week');

            // Consultation hours
            $table->time('start_time');
            $table->time('end_time');

            // Duration of each appointment slot, in minutes
            $table->unsignedSmallInteger('appointment_duration')
                ->default(20);

            // Maximum number of patients in this session
            $table->unsignedSmallInteger('max_patients')
                ->nullable();

            // Schedule validity
            $table->date('effective_from')->nullable();
            $table->date('effective_until')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(
                ['doctor_id', 'day_of_week', 'is_active'],
                'doctor_availability_schedule_index'
            );

            $table->index(
                ['department_id', 'day_of_week'],
                'doctor_availability_department_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_availability');
    }
};
