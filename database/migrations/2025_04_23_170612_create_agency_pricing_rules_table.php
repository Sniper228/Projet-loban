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
        Schema::create('agency_pricing_rules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignUuid('vehicle_type_id')->constrained('vehicle_types')->onDelete('cascade');
            $table->foreignUuid('pricing_rule_template_id')->constrained()->onDelete('cascade');
            $table->decimal('value', 10, 2);
            $table->enum('value_type', ['fixed', 'percent']);
            $table->timestamps();
            $table->softDeletes();
            $table->unique(
                ['company_id', 'vehicle_type_id', 'pricing_rule_template_id'],
                'agency_pricing_unique'
            );

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agency_pricing_rules');
    }
};
