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
        Schema::create('bon_munition', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bon_armema_id')->constrained('bon_armemas')->cascadeOnDelete();
            $table->integer('quant_bonmunition');
            $table->integer('quant_reelmunition')->nullable();
            $table->foreignId('munition_id')->constrained('munitions')->cascadeOnDelete();
            $table->foreignId('munition_compte_id')->constrained('munition_comptes')->cascadeOnDelete();
            $table->boolean('is_active')->default(true); // true = affectation en cours

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bon_munition');
    }
};
