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
        Schema::create('informatiques', function (Blueprint $table) {
            $table->id();
            $table->string('numero_serie');
            $table->string('designation')->nullable();
            $table->date('dateinfo');
            $table->foreignId('user_id')->constrained('users');
            $table->integer('tailecran')->nullable();
            $table->string('modelecran')->nullable();
            $table->string('etat');
            $table->string('photoinfo')->nullable();
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('type_info_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('couleur')->nullable();
            $table->string('provenance')->nullable();
            $table->text('observation')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informatiques');
    }
};
