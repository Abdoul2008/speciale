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
        Schema::create('pannes', function (Blueprint $table) {
            $table->id();
            $table->string('code_panne')->unique(); // Ex: PAN-2026-0001
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Utilisateur qui déclare

            // Type de panne
            $table->enum('type_panne', [
                'electricite',
                'plomberie',
                'infrastructure',
                'batiment',
                'menuiserie',
                'climatisation',
                'equipement',
                'autre'
            ])->default('autre');

            // Détails de la panne
            $table->string('materiel_concerne')->nullable(); // Nom ou référence du matériel
            $table->text('description_panne'); // Description détaillée
            $table->enum('niveau_urgence', ['faible', 'moyen', 'urgent', 'critique'])->default('moyen');

            // Statut de la panne
            $table->enum('statut', [
                'declaree',
                'en_analyse',
                'besoin_cree',
                'en_attente_appro',
                'en_reparation',
                'resolue',
                'cloturee'
            ])->default('declaree');

            // Dates importantes
            $table->dateTime('date_declaration');
            $table->dateTime('date_constat')->nullable();
            $table->dateTime('date_resolution')->nullable();

            // Informations supplémentaires
            $table->text('diagnostic')->nullable();
            $table->text('solution_appliquee')->nullable();
            $table->text('observations')->nullable();

            // Coût réel
            $table->decimal('cout_reel', 10, 2)->nullable();

            // Photos/Documents
            $table->json('photos')->nullable(); // URLs des photos
            $table->json('documents')->nullable(); // URLs des documents

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index(['service_id', 'statut']);
            $table->index('date_declaration');
            $table->index('type_panne');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pannes');
    }
};
