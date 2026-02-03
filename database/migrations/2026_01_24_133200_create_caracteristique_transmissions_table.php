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
        Schema::create('caracteristique_transmissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transmission_id')->nullable()->constrained('transmissions')->onDelete('cascade');
            $table->string('frequence')->nullable();
            $table->string('portee')->nullable();
            $table->string('puissance')->nullable();
            $table->string('bande')->nullable();
            $table->string('canal')->nullable();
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
        Schema::dropIfExists('caracteristique_transmissions');
    }
};
