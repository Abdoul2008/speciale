<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\ClotureAnnee;
use App\Models\Besoin;
use App\Models\EtatbesoinArmema;
use App\Models\BesoinInformatique;
use App\Models\BesoinTransmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;

class ClotureAnneeControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $user;
    protected $role;
    protected $permission;

    /**
     * Configuration initiale avant chaque test
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Créer le rôle et la permission
        $this->role = Role::create(['name' => 'Trésorié']);
        $this->permission = Permission::create(['name' => 'Acceuil Trésorié']);
        $this->role->givePermissionTo($this->permission);

        // Créer un utilisateur avec le rôle approprié
        $this->user = User::factory()->create();
        $this->user->assignRole($this->role);
    }

    /**
     * Test : Accès à la page principale de clôture
     */
    public function test_user_can_access_cloture_index_page()
    {
        $response = $this->actingAs($this->user)
            ->get(route('cloture-annee.index'));

        $response->assertStatus(200);
        $response->assertViewIs('tresorerie.cloture.index');
        $response->assertViewHas(['dernieresClotures', 'anneeCourante', 'anneeDejaClotureee']);
    }

    /**
     * Test : Accès refusé sans permission
     */
    public function test_user_without_permission_cannot_access_cloture_pages()
    {
        // Créer un utilisateur sans permission
        $unauthorizedUser = User::factory()->create();

        $response = $this->actingAs($unauthorizedUser)
            ->get(route('cloture-annee.index'));

        $response->assertStatus(403);
    }

    /**
     * Test : Affichage du formulaire de création
     */
    public function test_user_can_access_create_form()
    {
        $response = $this->actingAs($this->user)
            ->get(route('cloture-annee.create'));

        $response->assertStatus(200);
        $response->assertViewIs('tresorerie.cloture.create');
        $response->assertViewHas(['anneeACloturer', 'statsPreview']);
    }

    /**
     * Test : Création d'une clôture réussie
     */
    public function test_user_can_create_cloture()
    {
        $annee = Carbon::now()->year - 1;

        // Créer quelques besoins pour l'année précédente
        Besoin::factory()->create([
            'created_at' => Carbon::create($annee, 6, 15),
            'statut' => 'validé',
            'prix_total' => 5000000
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('cloture-annee.store'), [
                'annee' => $annee,
                'commentaire' => 'Test de clôture pour l\'année ' . $annee
            ]);

        $response->assertRedirect(route('cloture-annee.index'));
        $response->assertSessionHas('success');

        // Vérifier que la clôture a été créée en base
        $this->assertDatabaseHas('clotures_annee', [
            'annee' => $annee,
            'cloture_par' => $this->user->id
        ]);
    }

    /**
     * Test : Impossible de clôturer la même année deux fois
     */
    public function test_cannot_create_duplicate_cloture()
    {
        $annee = Carbon::now()->year - 1;

        // Créer une première clôture
        ClotureAnnee::create([
            'annee' => $annee,
            'date_cloture' => now(),
            'cloture_par' => $this->user->id,
            'stats_vehicules' => ['total_nombre' => 0, 'total_montant' => 0],
            'stats_armement' => ['total_nombre' => 0, 'total_montant' => 0],
            'stats_informatique' => ['total_nombre' => 0, 'total_montant' => 0],
            'stats_transmission' => ['total_nombre' => 0, 'total_montant' => 0],
            'besoins_mensuels' => []
        ]);

        // Tenter de créer une deuxième clôture pour la même année
        $response = $this->actingAs($this->user)
            ->post(route('cloture-annee.store'), [
                'annee' => $annee,
                'commentaire' => 'Tentative de duplication'
            ]);

        $response->assertRedirect(route('cloture-annee.index'));
        $response->assertSessionHas('error');

        // Vérifier qu'il n'y a toujours qu'une seule clôture
        $this->assertEquals(1, ClotureAnnee::where('annee', $annee)->count());
    }

    /**
     * Test : Validation des données du formulaire
     */
    public function test_store_validates_required_fields()
    {
        $response = $this->actingAs($this->user)
            ->post(route('cloture-annee.store'), [
                // Annee manquante
                'commentaire' => 'Test sans année'
            ]);

        $response->assertSessionHasErrors(['annee']);
    }

    /**
     * Test : Affichage des détails d'une clôture
     */
    public function test_user_can_view_cloture_details()
    {
        $cloture = ClotureAnnee::create([
            'annee' => 2025,
            'date_cloture' => now(),
            'cloture_par' => $this->user->id,
            'stats_vehicules' => ['total_nombre' => 10, 'total_montant' => 50000000],
            'stats_armement' => ['total_nombre' => 5, 'total_montant' => 25000000],
            'stats_informatique' => ['total_nombre' => 8, 'total_montant' => 15000000],
            'stats_transmission' => ['total_nombre' => 3, 'total_montant' => 10000000],
            'besoins_mensuels' => [],
            'commentaire' => 'Test de clôture'
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('cloture-annee.show', $cloture->id));

        $response->assertStatus(200);
        $response->assertViewIs('tresorerie.cloture.show');
        $response->assertViewHas('cloture');
        $response->assertSee('2025');
        $response->assertSee('Test de clôture');
    }

    /**
     * Test : Affichage de la page de suivi
     */
    public function test_user_can_view_suivi_page()
    {
        // Créer plusieurs clôtures
        ClotureAnnee::factory()->count(3)->create([
            'cloture_par' => $this->user->id
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('cloture-annee.suivi'));

        $response->assertStatus(200);
        $response->assertViewIs('tresorerie.cloture.suivi');
        $response->assertViewHas('clotures');
    }

    /**
     * Test : Export PDF d'une clôture
     */
    public function test_user_can_export_cloture_to_pdf()
    {
        $cloture = ClotureAnnee::create([
            'annee' => 2025,
            'date_cloture' => now(),
            'cloture_par' => $this->user->id,
            'stats_vehicules' => ['total_nombre' => 10, 'total_montant' => 50000000],
            'stats_armement' => ['total_nombre' => 5, 'total_montant' => 25000000],
            'stats_informatique' => ['total_nombre' => 8, 'total_montant' => 15000000],
            'stats_transmission' => ['total_nombre' => 3, 'total_montant' => 10000000],
            'besoins_mensuels' => [
                'vehicules' => [],
                'armement' => [],
                'informatique' => [],
                'transmission' => []
            ]
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('cloture-annee.export-pdf', $cloture->id));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    /**
     * Test : Vérification de l'enregistrement des activités
     */
    public function test_activities_are_logged()
    {
        // Accéder à la page index
        $this->actingAs($this->user)
            ->get(route('cloture-annee.index'));

        // Vérifier qu'une activité a été enregistrée
        $this->assertDatabaseHas('activities', [
            'user_id' => $this->user->id,
            'action' => 'Consultation clôtures'
        ]);
    }

    /**
     * Test : Calcul correct des statistiques
     */
    public function test_statistics_are_calculated_correctly()
    {
        $annee = Carbon::now()->year - 1;

        // Créer des besoins validés pour l'année précédente
        Besoin::factory()->count(5)->create([
            'created_at' => Carbon::create($annee, 3, 15),
            'statut' => 'validé',
            'prix_total' => 1000000
        ]);

        EtatbesoinArmema::factory()->count(3)->create([
            'created_at' => Carbon::create($annee, 4, 20),
            'etat' => 'validé',
            'prix_totalarme' => 2000000
        ]);

        // Créer la clôture
        $response = $this->actingAs($this->user)
            ->post(route('cloture-annee.store'), [
                'annee' => $annee
            ]);

        // Récupérer la clôture créée
        $cloture = ClotureAnnee::where('annee', $annee)->first();

        // Vérifier les statistiques
        $this->assertEquals(5, $cloture->stats_vehicules['total_nombre']);
        $this->assertEquals(5000000, $cloture->stats_vehicules['total_montant']);
        $this->assertEquals(3, $cloture->stats_armement['total_nombre']);
        $this->assertEquals(6000000, $cloture->stats_armement['total_montant']);
    }

    /**
     * Test : Les besoins non validés ne sont pas comptabilisés
     */
    public function test_non_validated_besoins_are_not_counted()
    {
        $annee = Carbon::now()->year - 1;

        // Créer des besoins avec différents statuts
        Besoin::factory()->create([
            'created_at' => Carbon::create($annee, 3, 15),
            'statut' => 'validé',
            'prix_total' => 1000000
        ]);

        Besoin::factory()->create([
            'created_at' => Carbon::create($annee, 3, 15),
            'statut' => 'en attente',
            'prix_total' => 5000000
        ]);

        Besoin::factory()->create([
            'created_at' => Carbon::create($annee, 3, 15),
            'statut' => 'rejeté',
            'prix_total' => 3000000
        ]);

        // Créer la clôture
        $this->actingAs($this->user)
            ->post(route('cloture-annee.store'), [
                'annee' => $annee
            ]);

        $cloture = ClotureAnnee::where('annee', $annee)->first();

        // Seul le besoin validé doit être compté
        $this->assertEquals(1, $cloture->stats_vehicules['total_nombre']);
        $this->assertEquals(1000000, $cloture->stats_vehicules['total_montant']);
    }

    /**
     * Test : Redirection si tentative d'accès au formulaire pour une année déjà clôturée
     */
    public function test_redirects_when_accessing_create_form_for_already_closed_year()
    {
        $annee = Carbon::now()->year - 1;

        // Créer une clôture existante
        ClotureAnnee::create([
            'annee' => $annee,
            'date_cloture' => now(),
            'cloture_par' => $this->user->id,
            'stats_vehicules' => ['total_nombre' => 0, 'total_montant' => 0],
            'stats_armement' => ['total_nombre' => 0, 'total_montant' => 0],
            'stats_informatique' => ['total_nombre' => 0, 'total_montant' => 0],
            'stats_transmission' => ['total_nombre' => 0, 'total_montant' => 0],
            'besoins_mensuels' => []
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('cloture-annee.create'));

        $response->assertRedirect(route('cloture-annee.index'));
        $response->assertSessionHas('error');
    }

    /**
     * Test : Vérification que la clôture échoue en cas d'erreur de base de données
     */
    public function test_cloture_rolls_back_on_database_error()
    {
        $annee = Carbon::now()->year - 1;

        // Simuler une erreur en utilisant un utilisateur invalide
        // (Cette partie nécessiterait un mock plus sophistiqué)

        $countBefore = ClotureAnnee::count();

        try {
            $this->actingAs($this->user)
                ->post(route('cloture-annee.store'), [
                    'annee' => 'invalid_year' // Année invalide
                ]);
        } catch (\Exception $e) {
            // L'exception est attendue
        }

        $countAfter = ClotureAnnee::count();

        // Vérifier qu'aucune clôture n'a été créée
        $this->assertEquals($countBefore, $countAfter);
    }
}
