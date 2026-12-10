<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_treatment_plans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('clinical_encounter_id')
                ->constrained('clinical_encounters')
                ->cascadeOnDelete();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            $table->foreignId('prescribed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('treatment_type', 50);
            
            $table->string('title', 255);

            $table->longText('description')->nullable();

            $table->longText('medication_details')->nullable();

            $table->longText('procedure_details')->nullable();

            $table->longText('patient_instructions')->nullable();

            $table->date('follow_up_date')->nullable();

            $table->enum('status', [
                'planned',
                'in_progress',
                'completed',
                'cancelled'
            ])->default('planned');

            $table->dateTime('started_at')->nullable();

            $table->dateTime('completed_at')->nullable();

            $table->timestamps();

            $table->index(['patient_id', 'created_at']);
            $table->index(['clinical_encounter_id']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_treatment_plans');
    }
};
