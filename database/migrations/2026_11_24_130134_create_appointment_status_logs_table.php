
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_status_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')
                ->constrained('appointments')
                ->restrictOnDelete();

            $table->string('previous_status', 30)->nullable();

            $table->string('new_status', 30);

            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('action', 50)->nullable();

            $table->text('reason')->nullable();

            $table->json('additional_data')->nullable();

            $table->timestamp('performed_at');

            $table->timestamps();

            $table->index(
                ['appointment_id', 'performed_at'],
                'appointment_status_history_index'
            );

            $table->index('new_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_status_logs');
    }
};
