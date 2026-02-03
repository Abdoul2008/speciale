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
        Schema::create('callibre_cats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categorie_munition_id')->constrained('categorie_munitions')->cascadeOnDelete();
            $table->string('calibre_cat');
            $table->text('obs_cat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('callibre_cats');
    }
};
