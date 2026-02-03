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
        Schema::create('maintenance_armes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arme_id')->nullable()->constrained('armes')->onDelete('cascade');
            $table->string('numero_serie_arme')->nullable(); // Si l'arme n'est pas dans le stock
            $table->string('numero_maintenance')->unique();
            $table->text('probleme_signale');
            $table->text('diagnostic')->nullable();
            $table->text('actions_effectuees')->nullable();
            $table->enum('statut', ['en_attente', 'en_cours', 'terminee', 'annulee'])->default('en_attente');
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->decimal('cout_total', 15, 2)->default(0);
            $table->string('technicien')->nullable();
            $table->text('observation')->nullable();
            $table->string('piece_jointe')->nullable(); // Fichier optionnel
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_armes');
    }
};
