<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void
    {
        Schema::table('legal_documents', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->foreignUuid('legal_document_type_id')->constrained()->cascadeOnDelete();
            $table->dropIndex(['type', 'is_active']);
            $table->dropUnique(['type', 'version']);
            $table->index(['legal_document_type_id', 'is_active']);
            $table->unique(['legal_document_type_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::table('legal_documents', function (Blueprint $table) {
            $table->dropForeign(['legal_document_type_id']);
            $table->dropColumn('legal_document_type_id');
            $table->string('type');
            $table->dropIndex(['legal_document_type_id', 'is_active']);
            $table->dropUnique(['legal_document_type_id', 'version']);
            $table->index(['type', 'is_active']);
            $table->unique(['type', 'version']);
        });
    }
};
