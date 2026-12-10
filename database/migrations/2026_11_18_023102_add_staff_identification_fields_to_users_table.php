
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('staff_category', 30)->nullable()
                ->after('is_active');

            $table->string('ippis_number', 50)->nullable()
                ->unique();

            $table->string('lcm_number', 50)->nullable()
                ->unique();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['ippis_number']);
            $table->dropUnique(['lcm_number']);

            $table->dropColumn([
                'staff_category',
                'ippis_number',
                'lcm_number',
            ]);
        });
    }
};
