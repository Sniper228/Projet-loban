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
        Schema::create('corridors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // POINT DE DÉPART
            $table->foreignUuid('origin_country_id')->constrained('countries')->onDelete('cascade');
            $table->string('origin_city');

            // POINT D'ARRIVÉE
            $table->foreignUuid('destination_country_id')->constrained('countries')->onDelete('cascade');
            $table->string('destination_city');

            $table->string('name'); // Exemple : BAMAKO - LOMÉ
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corridors');
    }
};
