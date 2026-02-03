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
        Schema::table('besoins', function (Blueprint $table) {
            // Renommer la colonne 'etat' en 'statut' si elle existe et statut n'existe pas
            if (Schema::hasColumn('besoins', 'etat') && !Schema::hasColumn('besoins', 'statut')) {
                $table->renameColumn('etat', 'statut');
            }

            // Ajouter la colonne 'motif_rejet' si elle n'existe pas
            if (!Schema::hasColumn('besoins', 'motif_rejet')) {
                $table->text('motif_rejet')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('besoins', function (Blueprint $table) {
            if (Schema::hasColumn('besoins', 'motif_rejet')) {
                $table->dropColumn('motif_rejet');
            }

            // Renommer 'statut' en 'etat' si nécessaire
            if (Schema::hasColumn('besoins', 'statut')) {
                $table->renameColumn('statut', 'etat');
            }
        });
    }
};
