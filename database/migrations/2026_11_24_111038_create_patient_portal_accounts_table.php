<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_portal_accounts', function (Blueprint $table) {
            $table->id();

            // Link to an existing hospital patient record
            $table->foreignId('patient_id')
                ->unique()
                ->constrained('patients')
                ->restrictOnDelete();

            // Patient login credentials
            $table->string('email')->unique();
            $table->string('password');

            // Account verification and status
            $table->timestamp('email_verified_at')->nullable();

            $table->enum('account_status', [
                'pending',
                'active',
                'suspended',
                'locked'
            ])->default('pending');

            $table->timestamp('last_login_at')->nullable();

            $table->rememberToken();

            $table->timestamps();

            $table->index('account_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_portal_accounts');
    }
};
