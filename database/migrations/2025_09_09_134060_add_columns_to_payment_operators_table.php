<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('payment_operators', function (Blueprint $table) {

            // Ajout des colonnes de tracking
            $table->uuid('created_by')->nullable()->after('created_at');
            $table->uuid('updated_by')->nullable()->after('updated_at');

            // Index pour les performances
            $table->index('created_by');
            $table->index('updated_by');

            // Clés étrangères
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('payment_operators', function (Blueprint $table) {
            // Supprimer les clés étrangères en premier
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);

            // Supprimer les index
            $table->dropIndex(['created_by']);
            $table->dropIndex(['updated_by']);

            // Supprimer les colonnes
            $table->dropColumn(['created_by', 'updated_by']);
        });
    }
};
