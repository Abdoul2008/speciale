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
        Schema::create('piece_maintenance_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('maintenance_informatique_id');
            $table->string('designation_piece');
            $table->string('reference')->nullable();
            $table->integer('quantite')->default(1);
            $table->decimal('prix_unitaire', 15, 2)->default(0);
            $table->decimal('prix_total', 15, 2)->default(0);
            $table->string('fournisseur')->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();

            $table->foreign('maintenance_informatique_id')->references('id')->on('maintenance_informatiques')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('piece_maintenance_infos');
    }
};
