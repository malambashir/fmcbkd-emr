<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_vital_signs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('clinical_encounter_id')
                ->constrained('clinical_encounters')
                ->cascadeOnDelete();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            $table->foreignId('recorded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->decimal('temperature', 4, 1)->nullable();
            $table->integer('pulse_rate')->nullable();
            $table->integer('respiratory_rate')->nullable();

            $table->string('blood_pressure_systolic', 10)->nullable();
            $table->string('blood_pressure_diastolic', 10)->nullable();

            $table->decimal('oxygen_saturation', 5, 2)->nullable();
            $table->decimal('weight', 6, 2)->nullable();
            $table->decimal('height', 6, 2)->nullable();
            $table->decimal('bmi', 5, 2)->nullable();

            $table->text('additional_observations')->nullable();

            $table->dateTime('recorded_at');

            $table->timestamps();

            $table->index(['patient_id', 'recorded_at']);
            $table->index(['clinical_encounter_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_vital_signs');
    }
};
