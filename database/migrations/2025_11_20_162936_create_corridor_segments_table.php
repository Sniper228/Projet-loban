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
        Schema::create('corridor_segments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('corridor_id')->constrained()->onDelete('cascade');
            $table->integer('order');
            $table->string('city_from');
            $table->string('city_to');
            $table->decimal('distance_km', 8, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corridor_segments');
    }
};
