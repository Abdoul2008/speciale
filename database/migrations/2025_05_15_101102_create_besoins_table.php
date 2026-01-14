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
        Schema::create('besoins', function (Blueprint $table) {
            $table->id();
            $table->string('libelle_etat');
            $table->uuid('libelle_etat_id');
            $table->string('designation');
            $table->string('quantite');
            $table->decimal('prix_unit', 10, 2)->nullable();
            $table->decimal('prix_total', 10, 2)->nullable();
            $table->string('etat')->default('en attente');
            $table->string('numero_groupe')->nullable()->after('id');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('observeB')->nullable();
            $table->string('autreB')->nullable();
            $table->timestamps();
             // Index
            $table->index('libelle_etat_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('besoins');
    }
};
