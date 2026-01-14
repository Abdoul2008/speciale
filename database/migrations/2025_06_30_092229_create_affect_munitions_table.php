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
        Schema::create('affect_munitions', function (Blueprint $table) {
            $table->id();
            $table->integer('quant_affectmunition');
            $table->integer('quant_reelmunition');
            $table->foreignId('munition_id')->constrained('munitions')->cascadeOnDelete();
            $table->foreignId('munition_compte_id')->constrained('munition_comptes')->cascadeOnDelete();
            $table->foreignId('affectarme_id')->constrained('affectarmes')->cascadeOnDelete();
            $table->date('date_affectmunition')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affect_munitions');
    }
};
