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
        Schema::table('transports', function (Blueprint $table) {
            $table->enum('insurance_provider', ['company', 'client', 'none'])
                  ->default('none')
                  ->after('company_id'); 

            $table->timestamp('liability_waiver_accepted_at')
                  ->nullable()
                  ->after('insurance_provider');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transports', function (Blueprint $table) {
            $table->dropColumn(['insurance_provider', 'liability_waiver_accepted_at']);
        });
    }
};
