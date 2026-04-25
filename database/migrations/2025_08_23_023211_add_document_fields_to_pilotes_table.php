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
        Schema::table('pilotes', function (Blueprint $table) {
            // Personal information
            $table->text('address')->nullable()->after('phone');
            $table->date('birth_date')->nullable()->after('address');

            // Driving license information
            $table->string('license_number')->nullable()->unique()->after('birth_date');
            $table->date('license_obtained_date')->nullable()->after('license_number');
            $table->date('license_expiry_date')->nullable()->after('license_obtained_date');
            $table->enum('license_type', ['A', 'A1', 'A2', 'B', 'BE', 'C', 'CE', 'D', 'DE'])->nullable()->after('license_expiry_date');

            // Identity card information
            $table->string('identity_card_number')->nullable()->unique()->after('license_type');
            $table->enum('identity_document_type', ['national_id', 'passport', 'residence_permit'])->default('national_id')->after('identity_card_number');
            $table->date('identity_card_expiry_date')->nullable()->after('identity_document_type');

            // Professional information
            $table->string('professional_card_number')->nullable()->unique()->after('identity_card_expiry_date');
            $table->date('professional_card_expiry_date')->nullable()->after('professional_card_number');

            // Status and validation
            $table->enum('status', ['pending', 'approved', 'suspended', 'rejected', 'missing_documents'])
                ->default('pending')->after('professional_card_expiry_date');
            $table->boolean('is_active')->default(true)->after('status');
            $table->boolean('documents_validated')->default(false)->after('is_active');
            $table->datetime('documents_validation_date')->nullable()->after('documents_validated');
            $table->foreignUuid('validator_id')->nullable()->constrained('users')->onDelete('set null')->after('documents_validation_date');

            // Additional information
            $table->text('comments')->nullable()->after('validator_id');
            $table->json('status_history')->nullable()->after('comments');

            // Indexes for performance
            $table->index(['status', 'is_active']);
            $table->index('license_expiry_date');
            $table->index('identity_card_expiry_date');
            $table->index('professional_card_expiry_date');
            $table->index('documents_validated');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pilotes', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex(['status', 'is_active']);
            $table->dropIndex(['license_expiry_date']);
            $table->dropIndex(['identity_card_expiry_date']);
            $table->dropIndex(['professional_card_expiry_date']);
            $table->dropIndex(['documents_validated']);

            // Drop foreign key constraint
            $table->dropForeign(['validator_id']);

            // Drop columns
            $table->dropColumn([
                'address',
                'birth_date',
                'license_number',
                'license_obtained_date',
                'license_expiry_date',
                'license_type',
                'identity_card_number',
                'identity_document_type',
                'identity_card_expiry_date',
                'professional_card_number',
                'professional_card_expiry_date',
                'status',
                'is_active',
                'documents_validated',
                'documents_validation_date',
                'validator_id',
                'comments',
                'status_history'
            ]);
        });
    }
};
