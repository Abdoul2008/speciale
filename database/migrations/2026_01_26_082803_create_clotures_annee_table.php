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
        Schema::create('clotures_annee', function (Blueprint $table) {
            $table->id();
            $table->year('annee')->unique();
            $table->date('date_cloture');
            $table->foreignId('cloture_par')->constrained('users');
            $table->json('stats_vehicules')->nullable();
            $table->json('stats_armement')->nullable();
            $table->json('stats_informatique')->nullable();
            $table->json('stats_transmission')->nullable();
            $table->json('besoins_mensuels')->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clotures_annee');
    }
};
