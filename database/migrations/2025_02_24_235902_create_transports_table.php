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
        Schema::create('transports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->nullable()->constrained('companies')->onDelete('cascade');
            $table->foreignUuid('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignUuid('pilote_id')->nullable()->constrained('pilotes')->onDelete('set null');
            $table->string('reference')->unique();
            $table->string('code');
            $table->text('proof')->nullable();
            $table->string('departure_address');
            $table->string('departure_contact');
            $table->string('arrival_address');
            $table->string('arrival_contact');
            $table->string('departure_latitute');
            $table->string('departure_longitude');
            $table->string('arrival_latitute');
            $table->string('arrival_longitude');
            $table->float('distance');
            $table->string('title')->nullable();
            $table->text('note')->nullable();
            $table->float('weight');
            $table->unsignedInteger('assistance_count')->default(0);
            $table->foreignUuid('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->float('total_price');
            $table->enum('status', ['pending', 'accepted', 'in progress', 'completed', 'canceled'])->default('pending');
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('progressed_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('canceled_at')->nullable();
            $table->integer('floor')->default(0);
            $table->boolean('fragile')->default(false)->nullable();
            $table->enum('payment_status', ['pending', 'processing', 'completed', 'failed', 'failed_permanently', 'paid_cash'])->default('pending');
            $table->timestamp('payment_processed_at')->nullable();
            $table->timestamp('payment_failed_at')->nullable();
            $table->text('payment_error')->nullable();
            $table->index('payment_status');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transports');
    }
};
