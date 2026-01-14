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
        Schema::create('bon_armemas', function (Blueprint $table) {
            $table->id();
            $table->string('ordre');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->string('nom');
            $table->string('prenom');
            $table->string('inco')->nullable();
            $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');

            $table->string('motif')->nullable();
            $table->date('date_bon');
            $table->text('observation')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bon_armemas');
    }
};
