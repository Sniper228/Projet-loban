<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('wallets', function (Blueprint $table) {
            $table->decimal('balance', 15, 2)->default(0)->change();
            $table->decimal('pending_balance', 15, 2)->default(0)->after('balance');
            $table->string('currency')->default('XOF')->after('pending_balance');
            $table->boolean('is_active')->default(true)->after('currency');

        });
    }

    public function down()
    {
        Schema::table('wallets', function (Blueprint $table) {
            $table->dropColumn(['pending_balance', 'currency', 'is_active']);
        });
    }
};
