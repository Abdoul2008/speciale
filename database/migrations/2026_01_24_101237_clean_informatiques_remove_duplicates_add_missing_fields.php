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
        Schema::table('informatiques', function (Blueprint $table) {
            // Supprimer les champs redondants (doublons avec caracteristique_materiels)
            $table->dropColumn(['tailecran', 'modelecran']);

            // Ajouter les champs manquants utilisés dans les vues
            $table->string('marque')->nullable()->after('designation');
            $table->string('modele')->nullable()->after('marque');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('informatiques', function (Blueprint $table) {
            // Restaurer les anciens champs
            $table->integer('tailecran')->nullable();
            $table->string('modelecran')->nullable();

            // Supprimer les nouveaux champs
            $table->dropColumn(['marque', 'modele']);
        });
    }
};
