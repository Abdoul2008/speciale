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
        Schema::create('mission_demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions')->cascadeOnDelete();
            $table->enum('type_parc', ['informatique', 'auto', 'armement', 'transmission', 'casernement']);
            $table->string('objet_demande');
            $table->integer('quantite');
            $table->text('observation')->nullable();
            $table->enum('statut', ['en_attente', 'traite', 'livre', 'refuse'])->default('en_attente');
            $table->text('reponse_parc')->nullable(); // Réponse de l'admin du parc
            $table->foreignId('traite_par')->nullable()->constrained('users')->nullOnDelete(); // Admin du parc
            $table->timestamp('traite_le')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mission_demandes');
    }
};
