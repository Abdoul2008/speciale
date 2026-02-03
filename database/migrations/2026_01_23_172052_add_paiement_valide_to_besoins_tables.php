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
        // Table besoins (véhicules)
        Schema::table('besoins', function (Blueprint $table) {
            $table->boolean('paiement_valide')->default(false)->after('vu_cdu');
            $table->timestamp('date_paiement')->nullable()->after('paiement_valide');
        });

        // Table etatbesoin_armemas (armement)
        Schema::table('etatbesoin_armemas', function (Blueprint $table) {
            $table->boolean('paiement_valide')->default(false)->after('vu_cdu');
            $table->timestamp('date_paiement')->nullable()->after('paiement_valide');
        });

        // Table besoins_informatiques (informatiques)
        Schema::table('besoins_informatiques', function (Blueprint $table) {
            $table->boolean('paiement_valide')->default(false)->after('vu_cdu');
            $table->timestamp('date_paiement')->nullable()->after('paiement_valide');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('besoins', function (Blueprint $table) {
            $table->dropColumn(['paiement_valide', 'date_paiement']);
        });

        Schema::table('etatbesoin_armemas', function (Blueprint $table) {
            $table->dropColumn(['paiement_valide', 'date_paiement']);
        });

        Schema::table('besoins_informatiques', function (Blueprint $table) {
            $table->dropColumn(['paiement_valide', 'date_paiement']);
        });
    }
};
