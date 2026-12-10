<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_encounters', function (Blueprint $table) {
            $table->id();

            // Patient attending the consultation
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            // Healthcare professional conducting the consultation
            $table->foreignId('attending_user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Encounter identification
            $table->string('encounter_number', 50)->unique();

            $table->dateTime('encounter_date');

            $table->enum('encounter_type', [
                'outpatient',
                'emergency',
                'inpatient',
                'follow_up',
                'other'
            ])->default('outpatient');

            $table->enum('status', [
                'open',
                'in_progress',
                'completed',
                'cancelled'
            ])->default('open');

            // Clinical information
            $table->text('chief_complaint')->nullable();

            $table->longText('history_of_present_illness')->nullable();

            $table->longText('relevant_medical_history')->nullable();

            $table->longText('clinical_examination')->nullable();

            $table->longText('assessment')->nullable();

            $table->longText('plan')->nullable();

            // Department and service information
            $table->string('department_name')->nullable();

            $table->string('consultation_location')->nullable();

            // Completion details
            $table->dateTime('completed_at')->nullable();

            $table->foreignId('completed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->softDeletes();

            $table->index(['patient_id', 'encounter_date']);

            $table->index(['attending_user_id', 'encounter_date']);

            $table->index(['status', 'encounter_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_encounters');
    }
};
