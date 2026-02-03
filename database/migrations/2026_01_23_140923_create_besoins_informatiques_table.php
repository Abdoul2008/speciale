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
        Schema::create('besoins_informatiques', function (Blueprint $table) {
            $table->id();
            $table->string('numero_groupe_info')->nullable()->after('id');
            $table->string('libelle_etat_info');
            $table->uuid('libelle_etat_info_id');
            $table->string('designation_info');
            $table->string('quantite_info');
            $table->decimal('prix_unit_info', 10, 2)->nullable();
            $table->decimal('prix_total_info', 10, 2)->nullable();
            $table->string('statut')->default('en attente');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('motif_rejet')->nullable();
            $table->string('observe_info')->nullable();
            $table->string('autre_info')->nullable();
            $table->timestamps();
            // Index
            $table->index('libelle_etat_info_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('besoins_informatiques');
    }
};
