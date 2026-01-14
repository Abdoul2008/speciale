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
        Schema::create('etatbesoin_armemas', function (Blueprint $table) {
            $table->id();
            $table->string('libelle_etatarme');
            $table->uuid('libelle_etatarme_id');
            $table->string('designationarme');
            $table->string('quantitearme');
            $table->decimal('prix_unitarme', 10, 2)->nullable();
            $table->decimal('prix_totalarme', 10, 2)->nullable();
            $table->string('etat')->default('en attente');
            $table->string('numero_groupearme')->nullable()->after('id');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('observeBarme')->nullable();
            $table->string('autreBarme')->nullable();
            $table->timestamps();
             // Index
            $table->index('libelle_etatarme_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etatbesoin_armemas');
    }
};
