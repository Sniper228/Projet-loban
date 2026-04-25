<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            // Business registration information
            $table->string('business_registration_number')->nullable()->unique()->after('country_id');
            $table->date('business_registration_date')->nullable()->after('business_registration_number');

            // Economic operator card information
            $table->string('economic_operator_card_number')->nullable()->unique()->after('business_registration_date');
            $table->date('economic_operator_card_expiry_date')->nullable()->after('economic_operator_card_number');

            // Responsible person identity information
            $table->string('responsible_person_name')->nullable()->after('economic_operator_card_expiry_date');
            $table->string('responsible_person_identity_number')->nullable()->unique()->after('responsible_person_name');
            $table->enum('responsible_person_identity_type', ['national_id', 'passport', 'residence_permit'])->default('national_id')->after('responsible_person_identity_number');
            $table->date('responsible_person_identity_expiry_date')->nullable()->after('responsible_person_identity_type');

            // Tax and legal information
            $table->string('tax_identification_number')->nullable()->unique()->after('responsible_person_identity_expiry_date');
            $table->string('vat_number')->nullable()->unique()->after('tax_identification_number');
            $table->enum('legal_form', ['sole_proprietorship', 'partnership', 'corporation', 'limited_company', 'cooperative', 'other'])->nullable()->after('vat_number');

            // Status and validation
            $table->enum('status', ['pending', 'approved', 'suspended', 'rejected', 'documents_incomplete'])
                  ->default('pending')->after('legal_form');
            $table->boolean('is_active')->default(true)->after('status');
            $table->boolean('documents_validated')->default(false)->after('is_active');
            $table->datetime('documents_validation_date')->nullable()->after('documents_validated');
            $table->foreignUuid('validator_id')->nullable()->constrained('users')->onDelete('set null')->after('documents_validation_date');

            // Additional information
            $table->text('description')->nullable()->after('validator_id');
            $table->text('comments')->nullable()->after('description');
            $table->json('status_history')->nullable()->after('comments');

            // Contact details
            $table->string('website')->nullable()->after('status_history');

            // Indexes for performance
            $table->index(['status', 'is_active']);
            $table->index('documents_validated');
            $table->index('economic_operator_card_expiry_date');
            $table->index('responsible_person_identity_expiry_date');
            $table->index('business_registration_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            // Drop indexes
            $table->dropIndex(['status', 'is_active']);
            $table->dropIndex(['documents_validated']);
            $table->dropIndex(['economic_operator_card_expiry_date']);
            $table->dropIndex(['responsible_person_identity_expiry_date']);
            $table->dropIndex(['business_registration_date']);

            // Drop foreign key constraint
            $table->dropForeign(['validator_id']);

            // Drop columns
            $table->dropColumn([
                'business_registration_number',
                'business_registration_date',
                'economic_operator_card_number',
                'economic_operator_card_expiry_date',
                'responsible_person_name',
                'responsible_person_identity_number',
                'responsible_person_identity_type',
                'responsible_person_identity_expiry_date',
                'tax_identification_number',
                'vat_number',
                'legal_form',
                'status',
                'is_active',
                'documents_validated',
                'documents_validation_date',
                'validator_id',
                'description',
                'comments',
                'status_history',
                'website',
            ]);
        });
    }
};
