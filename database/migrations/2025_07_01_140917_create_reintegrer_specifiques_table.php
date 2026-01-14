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
        Schema::create('reintegrer_specifiques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affectarme_id')->constrained()->onDelete('cascade');
            $table->foreignId('materielspecifique_id')->constrained()->onDelete('cascade');
            // $table->integer('quantite')->default(1);
            $table->date('date_reintegration')->nullable();
            $table->string('observation')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reintegrer_specifiques');
    }
};
