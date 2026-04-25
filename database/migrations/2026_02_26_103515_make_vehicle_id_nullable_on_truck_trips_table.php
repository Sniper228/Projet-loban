<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('truck_trips', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
        });

        Schema::table('truck_trips', function (Blueprint $table) {
            $table->uuid('vehicle_id')->nullable()->change();
        });

        Schema::table('truck_trips', function (Blueprint $table) {
            $table
                ->foreign('vehicle_id')
                ->references('id')
                ->on('vehicles')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
