<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'flight_number')) {
                $table->string('flight_number', 12)->nullable()->after('notes');
            }
            if (! Schema::hasColumn('bookings', 'flight_info')) {
                $table->json('flight_info')->nullable()->after('flight_number');
            }
            if (! Schema::hasColumn('bookings', 'flight_checked_at')) {
                $table->timestamp('flight_checked_at')->nullable()->after('flight_info');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['flight_number', 'flight_info', 'flight_checked_at']);
        });
    }
};
