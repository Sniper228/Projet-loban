<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('transports', function (Blueprint $table) {
            // Ajout de country_id (UUID)
            $table->uuid('country_id')->nullable()->after('id');

            // Ajout des colonnes de tracking
            $table->uuid('created_by')->nullable()->after('created_at');
            $table->uuid('updated_by')->nullable()->after('updated_at');

            // Index pour les performances
            $table->index('country_id');
            $table->index('created_by');
            $table->index('updated_by');

            // Clés étrangères
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('transports', function (Blueprint $table) {
            // Supprimer les clés étrangères en premier
            $table->dropForeign(['country_id']);
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);

            // Supprimer les index
            $table->dropIndex(['country_id']);
            $table->dropIndex(['created_by']);
            $table->dropIndex(['updated_by']);

            // Supprimer les colonnes
            $table->dropColumn(['country_id', 'created_by', 'updated_by']);
        });
    }
};
