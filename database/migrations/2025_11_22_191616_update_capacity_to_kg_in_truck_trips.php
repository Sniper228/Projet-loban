<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        Schema::table('truck_trips', function (Blueprint $table) {
            $table->decimal('total_capacity_kg', 12, 2)->nullable()->after('arrival_date');
            $table->decimal('available_capacity_kg', 12, 2)->nullable()->after('total_capacity_kg');
        });

        DB::table('truck_trips')->update([
            'total_capacity_kg' => DB::raw('total_capacity_tons * 1000'),
            'available_capacity_kg' => DB::raw('available_capacity_tons * 1000'),
        ]);

        Schema::table('truck_trips', function (Blueprint $table) {
            $table->dropColumn(['total_capacity_tons', 'available_capacity_tons']);
        });
    }

    public function down()
    {
        Schema::table('truck_trips', function (Blueprint $table) {
            $table->decimal('total_capacity_tons', 8, 2)->nullable();
            $table->decimal('available_capacity_tons', 8, 2)->nullable();
        });

        DB::table('truck_trips')->update([
            'total_capacity_tons' => DB::raw('total_capacity_kg / 1000'),
            'available_capacity_tons' => DB::raw('available_capacity_kg / 1000'),
        ]);

        Schema::table('truck_trips', function (Blueprint $table) {
            $table->dropColumn(['total_capacity_kg', 'available_capacity_kg']);
        });
    }
};
