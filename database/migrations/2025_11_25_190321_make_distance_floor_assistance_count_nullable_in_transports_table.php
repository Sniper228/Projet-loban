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
            $table->float('distance')->nullable()->change();
            $table->integer('floor')->nullable()->change();
            $table->unsignedInteger('assistance_count')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transports', function (Blueprint $table) {
            $table->float('distance')->nullable(false)->change();
            $table->integer('floor')->nullable(false)->default(0)->change();
            $table->unsignedInteger('assistance_count')->nullable(false)->default(0)->change();
        });
    }
};
