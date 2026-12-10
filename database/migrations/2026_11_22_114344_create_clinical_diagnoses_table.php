<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_diagnoses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('clinical_encounter_id')
                ->constrained('clinical_encounters')
                ->cascadeOnDelete();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            $table->foreignId('diagnosed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('diagnosis_name', 255);
            $table->string('diagnosis_code', 50)->nullable();

            $table->enum('diagnosis_type', [
                'primary',
                'secondary',
                'differential'
            ])->default('primary');

            $table->enum('status', [
                'active',
                'resolved',
                'ruled_out'
            ])->default('active');

            $table->text('clinical_notes')->nullable();

            $table->dateTime('diagnosed_at');

            $table->timestamps();

            $table->index(['patient_id', 'diagnosed_at']);
            $table->index(['clinical_encounter_id']);
            $table->index(['diagnosis_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_diagnoses');
    }
};
