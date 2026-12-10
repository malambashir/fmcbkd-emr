<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_blocks', function (Blueprint $table) {
            $table->id();

            // Doctor whose availability is blocked.
            // Null means the block applies to a clinic or department.
            $table->foreignId('doctor_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('department_id')
                ->nullable()
                ->constrained('departments')
                ->restrictOnDelete();

            $table->foreignId('unit_id')
                ->nullable()
                ->constrained('units')
                ->restrictOnDelete();

            // Block period
            $table->date('block_date');

            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            // Reason for unavailability
            $table->enum('block_type', [
                'doctor_leave',
                'meeting',
                'training',
                'clinic_closure',
                'public_holiday',
                'other'
            ]);

            $table->string('title', 255);
            $table->text('reason')->nullable();

            // Administrative tracking
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(
                ['block_date', 'is_active'],
                'appointment_blocks_date_index'
            );

            $table->index(
                ['doctor_id', 'block_date'],
                'appointment_blocks_doctor_index'
            );

            $table->index(
                ['department_id', 'block_date'],
                'appointment_blocks_department_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_blocks');
    }
};
