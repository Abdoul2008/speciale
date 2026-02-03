<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modifier la table pannes
        Schema::table('pannes', function (Blueprint $table) {
            // Supprimer les colonnes inutiles
            if (Schema::hasColumn('pannes', 'numero_serie')) {
                $table->dropColumn('numero_serie');
            }
            if (Schema::hasColumn('pannes', 'cout_estime')) {
                $table->dropColumn('cout_estime');
            }
        });

        // Vérifier si la colonne type_materiel existe (sinon c'est que type_panne existe déjà)
        if (Schema::hasColumn('pannes', 'type_materiel')) {
            // Supprimer l'ancien index
            DB::statement("DROP INDEX IF EXISTS pannes_type_materiel_index");

            // Supprimer la valeur par défaut
            DB::statement("ALTER TABLE pannes ALTER COLUMN type_materiel DROP DEFAULT");

            // Créer le nouveau type enum pour PostgreSQL
            DB::statement("CREATE TYPE type_panne_enum AS ENUM('electricite', 'plomberie', 'infrastructure', 'batiment', 'menuiserie', 'climatisation', 'equipement', 'autre')");

            // Renommer la colonne et changer le type
            DB::statement("ALTER TABLE pannes RENAME COLUMN type_materiel TO type_panne");
            DB::statement("ALTER TABLE pannes ALTER COLUMN type_panne TYPE type_panne_enum USING type_panne::text::type_panne_enum");
            DB::statement("ALTER TABLE pannes ALTER COLUMN type_panne SET DEFAULT 'autre'");

            // Ajouter le nouvel index
            DB::statement("CREATE INDEX pannes_type_panne_index ON pannes(type_panne)");
        }
        // Si type_panne existe déjà, cette migration n'a rien à faire
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Supprimer l'index
        DB::statement("DROP INDEX IF EXISTS pannes_type_panne_index");

        // Renommer la colonne
        DB::statement("ALTER TABLE pannes RENAME COLUMN type_panne TO type_materiel");

        // Supprimer le nouveau type enum
        DB::statement("DROP TYPE IF EXISTS type_panne_enum CASCADE");

        // Créer l'ancien type enum
        DB::statement("CREATE TYPE type_materiel_enum AS ENUM('informatique', 'transmission', 'vehicule', 'armement', 'infrastructure', 'mobilier', 'equipement', 'autre')");

        // Changer le type de la colonne
        DB::statement("ALTER TABLE pannes ALTER COLUMN type_materiel TYPE type_materiel_enum USING type_materiel::text::type_materiel_enum");
        DB::statement("ALTER TABLE pannes ALTER COLUMN type_materiel SET DEFAULT 'autre'");

        // Créer l'ancien index
        DB::statement("CREATE INDEX pannes_type_materiel_index ON pannes(type_materiel)");

        // Recréer les colonnes supprimées
        Schema::table('pannes', function (Blueprint $table) {
            $table->string('numero_serie')->nullable()->after('type_materiel');
            $table->decimal('cout_estime', 15, 2)->nullable()->after('description');
        });
    }
};
