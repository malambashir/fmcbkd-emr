<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_notifications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')
                ->constrained('appointments')
                ->restrictOnDelete();

            $table->foreignId('patient_id')
                ->constrained('patients')
                ->restrictOnDelete();

            // Notification recipient
            $table->string('recipient_email')->nullable();
            $table->string('recipient_phone', 30)->nullable();

            // Notification details
            $table->enum('notification_type', [
                'booking_received',
                'confirmation',
                'rejection',
                'cancellation',
                'rescheduling',
                'reminder'
            ]);

            $table->enum('channel', [
                'email',
                'sms'
            ]);

            $table->string('subject')->nullable();
            $table->text('message');

            // Delivery tracking
            $table->enum('status', [
                'pending',
                'sent',
                'failed'
            ])->default('pending');

            $table->timestamp('sent_at')->nullable();

            $table->text('failure_reason')->nullable();

            $table->unsignedSmallInteger('attempts')->default(0);

            $table->timestamps();

            $table->index(
                ['appointment_id', 'notification_type'],
                'appointment_notification_type_index'
            );

            $table->index(
                ['status', 'created_at'],
                'appointment_notification_delivery_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_notifications');
    }
};
