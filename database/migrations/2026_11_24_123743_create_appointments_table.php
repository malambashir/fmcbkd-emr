<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Unique hospital appointment reference
            $table->string('appointment_reference', 40)->unique();

            // Patient and assigned medical personnel
            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            $table->foreignId('doctor_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('department_id')
                ->constrained('departments')
                ->restrictOnDelete();

            $table->foreignId('unit_id')
                ->nullable()
                ->constrained('units')
                ->restrictOnDelete();

            // Booking channel
            $table->enum('booking_source', [
                'internal',
                'online',
                'doctor_referral'
            ])->default('internal');

            $table->foreignId('booked_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('patient_portal_account_id')
                ->nullable()
                ->constrained('patient_portal_accounts')
                ->restrictOnDelete();

            $table->foreignId('referred_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            // Appointment date and time
            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');

            // Visit information
            $table->string('reason_for_visit', 500)->nullable();
            $table->text('additional_notes')->nullable();

            // Appointment status
            $table->enum('status', [
                'pending',
                'confirmed',
                'checked_in',
                'waiting',
                'in_consultation',
                'completed',
                'cancelled',
                'no_show',
                'rescheduled',
                'rejected'
            ])->default('pending');

            // Confirmation
            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('confirmed_at')->nullable();

            // Cancellation
            $table->foreignId('cancelled_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('cancellation_reason')->nullable();

            // Link to clinical encounter
            $table->foreignId('clinical_encounter_id')
                ->nullable()
                ->constrained('clinical_encounters')
                ->restrictOnDelete();

            // Rescheduling relationship
            $table->foreignId('rescheduled_from_id')
                ->nullable()
                ->constrained('appointments')
                ->restrictOnDelete();

            // Patient arrival and completion
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(
                ['appointment_date', 'status'],
                'appointments_date_status_index'
            );

            $table->index(
                ['doctor_id', 'appointment_date'],
                'appointments_doctor_date_index'
            );

            $table->index(
                ['patient_id', 'appointment_date'],
                'appointments_patient_date_index'
            );

            $table->index(
                ['department_id', 'appointment_date'],
                'appointments_department_date_index'
            );

            $table->index('booking_source');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
