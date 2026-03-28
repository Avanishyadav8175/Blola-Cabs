<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->string('fuel_type')->nullable()->after('type');
            $table->boolean('is_active')->default(true)->after('image');
            $table->decimal('driver_allowance', 10, 2)->default(300)->after('rate_per_km');
            $table->integer('min_kms')->default(0)->after('driver_allowance');
            $table->boolean('is_ac')->default(true)->after('min_kms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn(['fuel_type', 'is_active', 'driver_allowance', 'min_kms', 'is_ac']);
        });
    }
};
