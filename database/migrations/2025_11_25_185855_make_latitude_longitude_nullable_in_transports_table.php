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
        Schema::table('transports', function (Blueprint $table) {
            $table->string('departure_latitute')->nullable()->change();
            $table->string('departure_longitude')->nullable()->change();
            $table->string('arrival_latitute')->nullable()->change();
            $table->string('arrival_longitude')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transports', function (Blueprint $table) {
            $table->string('departure_latitute')->nullable(false)->change();
            $table->string('departure_longitude')->nullable(false)->change();
            $table->string('arrival_latitute')->nullable(false)->change();
            $table->string('arrival_longitude')->nullable(false)->change();
        });
    }
};
