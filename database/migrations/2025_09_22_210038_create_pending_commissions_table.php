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
        Schema::create('pending_commissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('transport_id');
            $table->uuid('company_id');
            $table->uuid('customer_id');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('najah_commission', 10, 2);
            $table->decimal('company_amount', 10, 2);
            $table->enum('status', ['pending', 'paid', 'overdue', 'cancelled'])->default('pending');
            $table->string('payment_method')->default('cash_on_delivery');
            $table->date('due_date');
            $table->datetime('paid_at')->nullable();
            $table->decimal('paid_amount', 10, 2)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->foreign('transport_id')->references('id')->on('transports');
            $table->foreign('company_id')->references('id')->on('companies');
            $table->foreign('customer_id')->references('id')->on('users');

            $table->index(['status', 'due_date']);
            $table->index(['company_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pending_commissions');
    }
};
