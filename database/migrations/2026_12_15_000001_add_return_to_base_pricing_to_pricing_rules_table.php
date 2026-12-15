<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pricing_rules', function (Blueprint $table) {
            if (! Schema::hasColumn('pricing_rules', 'return_free_km')) {
                $table->decimal('return_free_km', 8, 2)->default(0)->after('approach_driver_max_km');
            }
            if (! Schema::hasColumn('pricing_rules', 'return_km_fare')) {
                $table->decimal('return_km_fare', 8, 2)->default(0)->after('return_free_km');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pricing_rules', function (Blueprint $table) {
            $table->dropColumn(['return_free_km', 'return_km_fare']);
        });
    }
};
