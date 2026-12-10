<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_next_of_kin', function (Blueprint $table) {
            $table->id();

            // Link next of kin to the patient
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->cascadeOnDelete();

            // Next-of-kin details
            $table->string('full_name', 200);
            $table->string('relationship', 100);
            $table->string('phone', 30);
            $table->string('alternate_phone', 30)->nullable();
            $table->text('address')->nullable();

            // Identify the primary next of kin
            $table->boolean('is_primary')->default(false);

            $table->timestamps();

            $table->index('patient_id');
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_next_of_kin');
    }
};
