<?php

namespace App\Http\Controllers;

use App\Models\AffectArm;
use App\Models\AffectChargeur;
use App\Models\AffectMunition;
use App\Models\AffectSpecifique;
use App\Models\Arme;
use App\Models\BonArme;
use App\Models\BonChargeur;
use App\Models\BonMunition;
use App\Models\BonSpecifique;
use App\Models\Chargeur;
use Carbon\Carbon;
use App\Models\Vehicule;
use App\Models\Conducteur;
use App\Models\EtatbesoinArmema;
use App\Models\Maintenance;
use App\Models\Materielspecifique;
use App\Models\Munition;
use App\Models\User;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {




        $vehiculesRepares = DB::table('maintenances')
            ->join('suivi_maintenances', 'maintenances.id', '=', 'suivi_maintenances.maintenance_id')
            ->selectRaw("DISTINCT COALESCE(CAST(vehicule_id AS TEXT), chassis_maint) AS identifiant")
            ->where(function ($query) {
                $query->whereNotNull('vehicule_id')
                    ->orWhereNotNull('chassis_maint');
            })
            ->where('suivi_maintenances.suivie', 'réparé') // attention à l'orthographe de la colonne (suivie ou suivi ?)
            ->count();

        $vehiculesEnMaintenance = DB::table('maintenances')
            ->selectRaw("DISTINCT COALESCE(CAST(vehicule_id AS TEXT), chassis_maint) AS identifiant")
            ->where(function ($query) {
                $query->whereNotNull('vehicule_id')
                    ->orWhereNotNull('chassis_maint');
            })
            ->count();

        $vehiculesActuellementEnMaintenance = $vehiculesEnMaintenance - $vehiculesRepares;

        $stats = [
            'totalArmes' => Arme::count(), // ou le modèle que tu utilises
            'totalMunitions' => Munition::count(), // ou le modèle que tu utilises
            'totalChargeurs' => Chargeur::count(), // ou le modèle que tu utilises
            'totalSpecifiques' => Materielspecifique::count(), // ou le modèle que tu utilises
            'totalVehicules' => Vehicule::count(),
            'vehiculesAffectes' => Vehicule::has('affectationActive')->count(),
            'vehiculesEnBons' => Vehicule::has('bonsEnAttente')->count(),
            'vehiculesEnMaintenance' => $vehiculesEnMaintenance,
            'totalConducteurs' => Conducteur::count(),
            'vehiculesActuellementEnMaintenance' => $vehiculesActuellementEnMaintenance,
            'vehiculesDisponibles' => Vehicule::whereDoesntHave('affectationActive')
                ->whereDoesntHave('bonsEnAttente')
                ->count(),
        ];
        $states = DB::table('besoins')
        ->selectRaw('
              TO_CHAR(DATE_TRUNC(\'month\', created_at), \'YYYY-MM\') as mois,
            COUNT(*) as designations,
            SUM(prix_total) as montant_total
        ')
        ->groupByRaw('DATE_TRUNC(\'month\', created_at)')
        ->orderByRaw('DATE_TRUNC(\'month\', created_at) DESC')
        ->get();

    // Calcul du montant maximal pour la barre de progression
    $maxMontant = $states->max('montant_total');
    $logins = UserLogin::with('user')
    ->whereBetween('logged_in_at', [now()->startOfWeek(), now()->endOfWeek()])
    ->orderBy('logged_in_at', 'desc')
    ->paginate(5); // Limite à 5 et pagine
        //utilisateur enregistrer
    $now = Carbon::now();
    $startOfThisWeek = $now->startOfWeek();
    $startOfLastWeek = $now->copy()->subWeek()->startOfWeek();
    $endOfLastWeek = $now->copy()->subWeek()->endOfWeek();

    $totalUsers = User::count();
    $totalActifs = User::where('statut', 'A')->count();
    $totalInactifs = User::where('statut', 'I')->count();

    $thisWeekUsers = User::where('created_at', '>=', $startOfThisWeek)->count();
    $lastWeekUsers = User::whereBetween('created_at', [$startOfLastWeek, $endOfLastWeek])->count();

    $growth = 0;
    if ($lastWeekUsers > 0) {
        $growth = (($thisWeekUsers - $lastWeekUsers) / $lastWeekUsers) * 100;
    } elseif ($thisWeekUsers > 0) {
        $growth = 100;
    }

    $stateArmemas = EtatbesoinArmema::select(
        DB::raw("TO_CHAR(created_at, 'YYYY-MM') as mois"),
        DB::raw("COUNT(*) as designations"),
        DB::raw("SUM(prix_totalarme) as montant_total")
    )
    ->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
    ->orderByDesc(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
    ->get();

    // Pourcentage max
    $maxMontant = $stateArmemas->max('montant_total') ?? 0;

            // 🔹 Armes en bon (distinctes, seulement actives)
            $armesEnBons = BonArme::where('is_active', true)->distinct('arme_id')->count('arme_id');

            // 🔹 Chargeurs en bon (somme totale, seulement actifs)
            $chargeursEnBons = BonChargeur::where('is_active', true)->sum('quant_bonchargeur');

            // 🔹 Munitions en bon (somme réelle, seulement actives)
            $munitionsEnBons = BonMunition::where('is_active', true)->sum('quant_reelmunition');

            // 🔹 Matériel spécifique en bon (distincts, seulement actifs)
            $materielSpecifiqueEnBons = BonSpecifique::where('is_active', true)->distinct('materielspecifique_id')->count('materielspecifique_id');

            // 🔹 Affectations (tu peux aussi filtrer si nécessaire selon ton système de réintégration)
            $BilanAffectations = [
                'armesAffectees' => AffectArm::count(),
                'chargeursAffectes' => AffectChargeur::sum('quant_affectchargeur'),
                'munitionsAffectees' => AffectMunition::sum('quant_reelmunition'),
                'materielSpecifiqueAffecte' => AffectSpecifique::count(),
            ];

            // 🔹 Fusionner bons et affectations pour affichage
            $BilanGeneral = [
                'armesEnBons' => $armesEnBons,
                'chargeursEnBons' => $chargeursEnBons,
                'munitionsEnBons' => $munitionsEnBons,
                'materielSpecifiqueEnBons' => $materielSpecifiqueEnBons,
                'armesAffectees' => $BilanAffectations['armesAffectees'],
                'chargeursAffectes' => $BilanAffectations['chargeursAffectes'],
                'munitionsAffectees' => $BilanAffectations['munitionsAffectees'],
                'materielSpecifiqueAffecte' => $BilanAffectations['materielSpecifiqueAffecte'],
            ];


        return view('layouts.dashboard.dashboard', compact('stats','states','totalUsers', 'BilanGeneral', 'totalActifs', 'totalInactifs',
        'growth', 'maxMontant','vehiculesRepares', 'logins','stateArmemas','maxMontant'));
    }
}

