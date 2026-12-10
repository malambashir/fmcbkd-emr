<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_notes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('clinical_encounter_id')
                ->constrained('clinical_encounters')
                ->cascadeOnDelete();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            $table->foreignId('author_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('note_type', [
                'doctor',
                'nursing',
                'progress',
                'consultation',
                'discharge',
                'other'
            ])->default('progress');

            $table->string('title', 255)->nullable();

            $table->longText('note_content');

            $table->dateTime('recorded_at');

            $table->boolean('is_confidential')->default(false);

            $table->timestamps();

            $table->index(['patient_id', 'recorded_at']);
            $table->index(['clinical_encounter_id']);
            $table->index(['author_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_notes');
    }
};
