<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\ClotureAnnee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ClotureAnneeModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test : Créer une clôture avec la factory
     */
    public function test_can_create_cloture_with_factory()
    {
        $cloture = ClotureAnnee::factory()->create();

        $this->assertInstanceOf(ClotureAnnee::class, $cloture);
        $this->assertDatabaseHas('clotures_annee', [
            'id' => $cloture->id
        ]);
    }

    /**
     * Test : Les attributs JSON sont correctement castés en tableau
     */
    public function test_json_attributes_are_cast_to_array()
    {
        $cloture = ClotureAnnee::factory()->create();

        $this->assertIsArray($cloture->stats_vehicules);
        $this->assertIsArray($cloture->stats_armement);
        $this->assertIsArray($cloture->stats_informatique);
        $this->assertIsArray($cloture->stats_transmission);
        $this->assertIsArray($cloture->besoins_mensuels);
    }

    /**
     * Test : Relation avec l'utilisateur
     */
    public function test_cloture_belongs_to_user()
    {
        $user = User::factory()->create();
        $cloture = ClotureAnnee::factory()->create([
            'cloture_par' => $user->id
        ]);

        $this->assertInstanceOf(User::class, $cloture->cloturePar);
        $this->assertEquals($user->id, $cloture->cloturePar->id);
    }

    /**
     * Test : L'année est correctement castée en entier
     */
    public function test_annee_is_cast_to_integer()
    {
        $cloture = ClotureAnnee::factory()->create([
            'annee' => 2025
        ]);

        $this->assertIsInt($cloture->annee);
        $this->assertEquals(2025, $cloture->annee);
    }

    /**
     * Test : La date de clôture est correctement castée
     */
    public function test_date_cloture_is_cast_to_date()
    {
        $cloture = ClotureAnnee::factory()->create();

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $cloture->date_cloture);
    }

    /**
     * Test : Factory avec statistiques élevées
     */
    public function test_factory_with_high_stats()
    {
        $cloture = ClotureAnnee::factory()->withHighStats()->create();

        $this->assertGreaterThan(50, $cloture->stats_vehicules['total_nombre']);
        $this->assertGreaterThan(200000000, $cloture->stats_vehicules['total_montant']);
    }

    /**
     * Test : Factory sans activité
     */
    public function test_factory_with_no_activity()
    {
        $cloture = ClotureAnnee::factory()->withNoActivity()->create();

        $this->assertEquals(0, $cloture->stats_vehicules['total_nombre']);
        $this->assertEquals(0, $cloture->stats_armement['total_nombre']);
        $this->assertEquals(0, $cloture->stats_informatique['total_nombre']);
        $this->assertEquals(0, $cloture->stats_transmission['total_nombre']);
        $this->assertEmpty($cloture->besoins_mensuels['vehicules']);
    }

    /**
     * Test : Factory pour une année spécifique
     */
    public function test_factory_for_specific_year()
    {
        $cloture = ClotureAnnee::factory()->forYear(2023)->create();

        $this->assertEquals(2023, $cloture->annee);
    }

    /**
     * Test : Les champs fillable fonctionnent correctement
     */
    public function test_fillable_attributes()
    {
        $data = [
            'annee' => 2025,
            'date_cloture' => now(),
            'cloture_par' => User::factory()->create()->id,
            'stats_vehicules' => ['total_nombre' => 10, 'total_montant' => 50000000],
            'stats_armement' => ['total_nombre' => 5, 'total_montant' => 25000000],
            'stats_informatique' => ['total_nombre' => 8, 'total_montant' => 15000000],
            'stats_transmission' => ['total_nombre' => 3, 'total_montant' => 10000000],
            'besoins_mensuels' => [],
            'commentaire' => 'Test commentaire'
        ];

        $cloture = ClotureAnnee::create($data);

        $this->assertEquals(2025, $cloture->annee);
        $this->assertEquals('Test commentaire', $cloture->commentaire);
        $this->assertEquals(10, $cloture->stats_vehicules['total_nombre']);
    }

    /**
     * Test : Contrainte d'unicité sur l'année
     */
    public function test_annee_must_be_unique()
    {
        ClotureAnnee::factory()->create(['annee' => 2025]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        ClotureAnnee::factory()->create(['annee' => 2025]);
    }

    /**
     * Test : Le commentaire peut être null
     */
    public function test_commentaire_can_be_null()
    {
        $cloture = ClotureAnnee::factory()->create([
            'commentaire' => null
        ]);

        $this->assertNull($cloture->commentaire);
    }

    /**
     * Test : Les timestamps sont automatiquement gérés
     */
    public function test_timestamps_are_managed()
    {
        $cloture = ClotureAnnee::factory()->create();

        $this->assertNotNull($cloture->created_at);
        $this->assertNotNull($cloture->updated_at);
    }

    /**
     * Test : Calcul du total général
     */
    public function test_can_calculate_total_general()
    {
        $cloture = ClotureAnnee::factory()->create([
            'stats_vehicules' => ['total_nombre' => 10, 'total_montant' => 50000000],
            'stats_armement' => ['total_nombre' => 5, 'total_montant' => 25000000],
            'stats_informatique' => ['total_nombre' => 8, 'total_montant' => 15000000],
            'stats_transmission' => ['total_nombre' => 3, 'total_montant' => 10000000],
        ]);

        $totalGeneral =
            $cloture->stats_vehicules['total_montant'] +
            $cloture->stats_armement['total_montant'] +
            $cloture->stats_informatique['total_montant'] +
            $cloture->stats_transmission['total_montant'];

        $this->assertEquals(100000000, $totalGeneral);
    }

    /**
     * Test : Structure des besoins mensuels
     */
    public function test_besoins_mensuels_structure()
    {
        $cloture = ClotureAnnee::factory()->create();

        $this->assertArrayHasKey('vehicules', $cloture->besoins_mensuels);
        $this->assertArrayHasKey('armement', $cloture->besoins_mensuels);
        $this->assertArrayHasKey('informatique', $cloture->besoins_mensuels);
        $this->assertArrayHasKey('transmission', $cloture->besoins_mensuels);

        $this->assertIsArray($cloture->besoins_mensuels['vehicules']);
        $this->assertIsArray($cloture->besoins_mensuels['armement']);
        $this->assertIsArray($cloture->besoins_mensuels['informatique']);
        $this->assertIsArray($cloture->besoins_mensuels['transmission']);
    }
}
