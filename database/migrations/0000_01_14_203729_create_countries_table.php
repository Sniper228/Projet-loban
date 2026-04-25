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
        Schema::create('countries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name'); // France, Sénégal, Côte d'Ivoire
            $table->string('code', 2)->unique(); // FR, SN, CI (ISO 3166-1 alpha-2)
            $table->string('code_alpha3', 3)->unique(); // FRA, SEN, CIV (ISO 3166-1 alpha-3)
            $table->string('currency_code', 3)->nullable(); // EUR, XOF, XOF
            $table->string('phone_prefix', 10)->nullable(); // +33, +221, +225
            $table->string('timezone')->nullable(); // Europe/Paris, Africa/Dakar
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
