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
        Schema::create('driver_contracts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('pilote_id')->constrained('pilotes')->onDelete('cascade');
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'terminated', 'suspended'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['company_id', 'status', 'end_date']);
            $table->index(['pilote_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_contracts');
    }
};
