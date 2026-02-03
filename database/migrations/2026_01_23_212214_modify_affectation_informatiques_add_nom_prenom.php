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
        Schema::table('affectation_informatiques', function (Blueprint $table) {
            $table->string('nom')->nullable()->after('informatique_id');
            $table->string('prenom')->nullable()->after('nom');
            $table->string('grade')->nullable()->after('prenom');
            $table->string('fonction')->nullable()->after('grade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affectation_informatiques', function (Blueprint $table) {
            $table->dropColumn(['nom', 'prenom', 'grade', 'fonction']);
        });
    }
};
