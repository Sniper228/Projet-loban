<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->enum('type', [
                'deposit', 'withdrawal', 'transfer', 'payment_received',
                'commission', 'refund', 'fee','debit'
            ])->change();

            $table->decimal('amount', 15, 2)->change();
            $table->decimal('balance_before', 15, 2)->after('amount');
            $table->decimal('balance_after', 15, 2)->after('balance_before');
            $table->string('reference')->unique()->after('balance_after');
            $table->json('metadata')->nullable()->after('description');
            $table->string('status')->default('completed')->after('metadata');

            $table->nullableUuidMorphs('related_entity');
            $table->uuid('processed_by')->nullable()->after('related_user_id');
            $table->foreign('processed_by')->references('id')->on('users');


        });
    }

    public function down()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropForeign(['processed_by']);
            $table->dropColumn([
                'balance_before', 'balance_after', 'reference',
                'metadata', 'status', 'related_entity_type',
                'related_entity_id', 'processed_by'
            ]);
        });
    }
};
