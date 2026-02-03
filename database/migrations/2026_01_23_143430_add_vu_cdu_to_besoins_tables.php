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
        // Ajouter le champ vu_cdu à la table besoins (parc auto)
        Schema::table('besoins', function (Blueprint $table) {
            $table->boolean('vu_cdu')->default(false)->after('motif_rejet');
        });

        // Ajouter le champ vu_cdu à la table etatbesoin_armemas (parc armement)
        Schema::table('etatbesoin_armemas', function (Blueprint $table) {
            $table->boolean('vu_cdu')->default(false)->after('observeBarme');
        });

        // Ajouter le champ vu_cdu à la table besoins_informatiques
        Schema::table('besoins_informatiques', function (Blueprint $table) {
            $table->boolean('vu_cdu')->default(false)->after('motif_rejet');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('besoins', function (Blueprint $table) {
            $table->dropColumn('vu_cdu');
        });

        Schema::table('etatbesoin_armemas', function (Blueprint $table) {
            $table->dropColumn('vu_cdu');
        });

        Schema::table('besoins_informatiques', function (Blueprint $table) {
            $table->dropColumn('vu_cdu');
        });
    }
};
