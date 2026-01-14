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
        Schema::create('affect_chargeurs', function (Blueprint $table) {
            $table->id();
            $table->integer('quant_affectchargeur');
            $table->foreignId('chargeur_id')->constrained('chargeurs')->cascadeOnDelete();
            $table->foreignId('affectarme_id')->constrained('affectarmes')->cascadeOnDelete();
            $table->date('date_affectchargeur')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affect_chargeurs');
    }
};
