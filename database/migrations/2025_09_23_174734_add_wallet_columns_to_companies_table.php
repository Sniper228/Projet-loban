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
        Schema::table('companies', function (Blueprint $table) {
            $table->boolean('cash_payment_blocked')
                ->default(false);

            $table->float('minimum_wallet_balance')
                ->default(10000.00)->nullable();

            $table->float('wallet_warning_threshold')
                ->default(8000.00)
                ->after('minimum_wallet_balance')->nullable();
        });
    }


    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn([
                'cash_payment_blocked',
                'minimum_wallet_balance',
                'wallet_warning_threshold',
            ]);
        });
    }
};
