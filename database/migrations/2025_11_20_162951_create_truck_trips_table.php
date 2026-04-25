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
        Schema::create('truck_trips', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignUuid('corridor_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('vehicle_id')->constrained()->onDelete('cascade');
            $table->dateTime('departure_date');
            $table->dateTime('arrival_date')->nullable();
            $table->decimal('total_capacity_tons', 8, 2)->nullable();
            $table->decimal('available_capacity_tons', 8, 2)->nullable();
            $table->boolean('is_return_trip')->default(false)->nullable();
            $table->enum('status', ['planned', 'in_progress', 'completed', 'canceled'])->default('planned');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('truck_trips');
    }
};
