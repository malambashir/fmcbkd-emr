<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_settings', function (Blueprint $table) {
            $table->id();

            // Setting identification
            $table->string('setting_key', 100)->unique();
            $table->text('setting_value')->nullable();

            // Setting description
            $table->string('description')->nullable();

            // Data type: string, integer, boolean, json
            $table->string('value_type', 20)->default('string');

            // Administrative control
            $table->boolean('is_active')->default(true);

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_settings');
    }
};
