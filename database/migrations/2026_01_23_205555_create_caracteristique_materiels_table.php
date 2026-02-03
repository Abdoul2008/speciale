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
        Schema::create('caracteristique_materiels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('informatique_id')->nullable()->constrained('informatiques')->onDelete('cascade');
            $table->string('processeur')->nullable();
            $table->string('ram')->nullable();
            $table->string('disque')->nullable();
            $table->string('taille_ecran')->nullable();
            $table->string('systeme')->nullable();
            $table->text('autres_details')->nullable();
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
        Schema::dropIfExists('caracteristique_materiels');
    }
};
