
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_duplicate_audits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('review_id')
                ->constrained('patient_duplicate_reviews')
                ->restrictOnDelete();

            $table->foreignId('performed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('action', 50);

            $table->string('previous_status', 30)->nullable();

            $table->string('new_status', 30)->nullable();

            $table->text('reason')->nullable();

            $table->json('additional_data')->nullable();

            $table->timestamp('performed_at');

            $table->timestamps();

            $table->index('action');
            $table->index('performed_by');
            $table->index('performed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_duplicate_audits');
    }
};
