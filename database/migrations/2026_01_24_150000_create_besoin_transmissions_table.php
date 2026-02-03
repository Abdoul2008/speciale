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
        Schema::create('besoin_transmissions', function (Blueprint $table) {
            $table->id();
            $table->string('numero_groupe')->nullable()->comment('Numéro de groupe format: EBT-YYYY-NNN');
            $table->string('libelle_etat')->comment('Titre de l\'état de besoin');
            $table->uuid('libelle_etat_id')->comment('Identifiant unique du groupe');
            $table->string('designation')->comment('Désignation du matériel de transmission');
            $table->integer('quantite')->comment('Quantité demandée');
            $table->decimal('prix_unit', 15, 2)->default(0)->comment('Prix unitaire');
            $table->decimal('prix_total', 15, 2)->default(0)->comment('Prix total (quantite * prix_unit)');
            $table->enum('statut', ['en_attente', 'en_cours', 'valide', 'rejete'])->default('en_attente');
            $table->text('motif_rejet')->nullable()->comment('Motif en cas de rejet');
            $table->text('observe')->nullable()->comment('Observations');
            $table->text('autre')->nullable()->comment('Informations complémentaires');
            $table->boolean('vu_cdu')->default(false)->comment('Vu par le Commandant d\'Unité');
            $table->boolean('paiement_valide')->default(false)->comment('Paiement validé par la Trésorerie');
            $table->date('date_paiement')->nullable()->comment('Date de validation du paiement');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index('libelle_etat_id');
            $table->index('numero_groupe');
            $table->index('statut');
            $table->index('vu_cdu');
            $table->index('paiement_valide');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('besoin_transmissions');
    }
};
