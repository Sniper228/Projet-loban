<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('transports', function (Blueprint $table) {
            $table->enum('payment_method', ['cash_on_delivery', 'online'])->default('cash_on_delivery');
        });
    }

    public function down()
    {
        Schema::table('transports', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
    }
};
