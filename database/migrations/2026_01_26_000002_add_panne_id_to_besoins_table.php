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
        Schema::table('besoins', function (Blueprint $table) {
            // Ajouter la relation avec les pannes
            if (!Schema::hasColumn('besoins', 'panne_id')) {
                $table->foreignId('panne_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('pannes')
                    ->onDelete('set null');
            }

            // Ajouter le service_id si non existant
            if (!Schema::hasColumn('besoins', 'service_id')) {
                $table->foreignId('service_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('services')
                    ->onDelete('set null');
            }

            // Ajouter un champ pour le type de besoin
            if (!Schema::hasColumn('besoins', 'type_besoin')) {
                $table->enum('type_besoin', ['normal', 'panne', 'urgence'])
                    ->default('normal')
                    ->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('besoins', function (Blueprint $table) {
            if (Schema::hasColumn('besoins', 'panne_id')) {
                $table->dropForeign(['panne_id']);
                $table->dropColumn('panne_id');
            }

            if (Schema::hasColumn('besoins', 'service_id')) {
                $table->dropForeign(['service_id']);
                $table->dropColumn('service_id');
            }

            if (Schema::hasColumn('besoins', 'type_besoin')) {
                $table->dropColumn('type_besoin');
            }
        });
    }
};
