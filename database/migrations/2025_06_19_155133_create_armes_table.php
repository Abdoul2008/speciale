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
        Schema::create('armes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('photo')->nullable();
            $table->string('numero_serie');
            $table->foreignId('categorie_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('marquearme_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('typearme_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('calibre_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('etat');
            $table->string('couleur')->nullable();
            $table->string('provenance')->nullable();
            $table->date('date_creation');
            $table->text('observation')->nullable();         
            $table->timestamps();
            $table->boolean('is_affecte')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('armes');
    }
};
