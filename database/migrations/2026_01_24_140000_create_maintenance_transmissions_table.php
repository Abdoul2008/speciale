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
        Schema::create('maintenance_transmissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transmission_id')->nullable()->constrained('transmissions')->onDelete('cascade');
            $table->text('materiel_non_stocke')->nullable();
            $table->string('numero_maintenance')->unique();
            $table->text('probleme_signale');
            $table->text('diagnostic')->nullable();
            $table->text('actions_effectuees')->nullable();
            $table->enum('statut', ['en_cours', 'repare', 'declasse'])->default('en_cours');
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->decimal('cout_total', 15, 2)->default(0);
            $table->string('technicien')->nullable();
            $table->text('observation')->nullable();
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
        Schema::dropIfExists('maintenance_transmissions');
    }
};
