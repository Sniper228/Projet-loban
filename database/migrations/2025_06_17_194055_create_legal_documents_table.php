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
        Schema::create('legal_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->string('version');
            $table->longText('content');
            $table->text('summary_changes')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamp('effective_date');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['type', 'is_active']);
            $table->unique(['type', 'version']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_documents');
    }
};
