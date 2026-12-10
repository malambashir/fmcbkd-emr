<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_duplicate_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('matched_patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            $table->json('patient_data');

            $table->foreignId('requested_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->text('review_reason')->nullable();

            $table->foreignId('created_patient_id')
                ->nullable()
                ->constrained('patients')
                ->restrictOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('requested_by');
            $table->index('reviewed_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_duplicate_reviews');
    }
};
