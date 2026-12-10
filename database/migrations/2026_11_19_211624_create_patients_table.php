<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            // Hospital identification number
            // Generated automatically after patient creation
            $table->string('hospital_number', 20)->nullable()->unique();

            // Patient biodata
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);

            $table->date('date_of_birth')->nullable();
            $table->string('sex', 20);
            $table->string('marital_status', 30)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->string('nationality', 100)->default('Nigerian');

            // Contact information
            $table->string('phone', 30);
            $table->string('alternate_phone', 30)->nullable();
            $table->string('email')->nullable();

            // Residential address
            $table->text('residential_address')->nullable();
            $table->string('state', 100)->nullable();
            $table->string('lga', 100)->nullable();

            // Record status
            $table->string('status', 20)->default('active');

            // Staff member responsible for registration
            $table->foreignId('registered_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Search indexes
            $table->index(['first_name', 'last_name']);
            $table->index('phone');
            $table->index('date_of_birth');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
