<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBonsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users');
            $table->decimal('quant_bon')->nullable();
            $table->string('libelle_bon');
            $table->string('serv_bon');
            $table->string('inco_bon');
            $table->string('name_bon');
            $table->string('etat_bon')->default('en attente'); // Déjà présent;
            $table->date('date_bon');
            $table->string('obs_bon')->nullable();
            $table->string('autre_bon')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Pour la suppression douce
        });
            // Table pivot pour la relation many-to-many avec les véhicules
        Schema::create('bon_vehicule', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bon_id')->constrained('bons')->cascadeOnDelete();
            $table->foreignId('vehicule_id')->constrained('vehicules')->cascadeOnDelete();
            $table->boolean('principal')->default(false); // Pour identifier le véhicule principal
            $table->timestamps();
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bon_vehicule');
        Schema::dropIfExists('bons');
    }
};
