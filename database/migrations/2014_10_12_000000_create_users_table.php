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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('prename');
            $table->foreignId('service_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('phone')->nullable();
            $table->string('sexe')->nullable();
            $table->date('date')->nullable();
            $table->string('photoUser')->nullable();
            $table->string('fonction')->nullable();
            $table->string('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('secteur')->nullable();
            $table->string('Npren')->nullable(); // Nom & prénom de la personne à prévenir
            $table->string('phone1')->nullable();
            $table->string('phone2')->nullable();
            $table->string('statut');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('must_change_password')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
