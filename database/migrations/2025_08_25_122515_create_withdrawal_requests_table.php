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
        Schema::create('withdrawal_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('wallet_id')->constrained()->onDelete('cascade');
            $table->morphs('ownerable');
            // Détails de la demande
            $table->decimal('amount', 15, 2);
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed', 'failed'])->default('pending');

            // Méthode de paiement
            $table->enum('payment_method', ['bank_transfer', 'mobile_money', 'check', 'cash']);
            $table->json('payment_details'); // Détails selon la méthode

            // Raisons et commentaires
            $table->text('reason')->nullable();
            $table->text('admin_comments')->nullable();

            // Approbation
            $table->foreignUuid('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Audit et traçabilité
            $table->string('reference')->unique();
            $table->json('processing_details')->nullable(); // Détails du traitement externe
            $table->integer('retry_count')->default(0);
            $table->timestamp('last_retry_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index pour performance
            $table->index(['status', 'created_at']);
            $table->index(['wallet_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawal_requests');
    }
};
