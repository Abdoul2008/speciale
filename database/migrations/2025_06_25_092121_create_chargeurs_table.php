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
        Schema::create('chargeurs', function (Blueprint $table) {
            $table->id();
            $table->string('materiau')->nullable();
            $table->integer('capacite');
            $table->integer('quant_chargeur');
            $table->string('etat');
            $table->date('date_aqui');

            // Relations
            $table->foreignId('calibre_id')->nullable()->constrained('calibres')->onDelete('set null');
            $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('set null');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->text('observe_chargeur')->nullable();
            $table->string('autre')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chargeurs');
    }
};
