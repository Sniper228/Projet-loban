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
        Schema::create('country_operators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->json('specific_config')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreignUuid('country_id')->references('id')->on('countries')->onDelete('cascade');
            $table->foreignUuid('payment_operator_id')->references('id')->on('payment_operators')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('country_operators');
    }
};
