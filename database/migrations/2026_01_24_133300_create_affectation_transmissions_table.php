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
        Schema::create('affectation_transmissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transmission_id')->constrained('transmissions')->onDelete('cascade');
            $table->string('nom');
            $table->string('prenom');
            $table->string('grade')->nullable();
            $table->string('fonction')->nullable();
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('set null');
            $table->date('date_affectation');
            $table->date('date_retour')->nullable();
            $table->text('observation')->nullable();
            $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('affectation_transmissions');
    }
};
