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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignUuid('vehicle_type_id')->constrained('vehicle_types')->onDelete('cascade');
            $table->float('capacity');
            $table->string('brand');
            $table->string('model');
            $table->string('registration_number')->unique();
            $table->string('type');
            $table->integer('year');
            $table->string('color')->nullable();
            $table->integer('mileage')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
