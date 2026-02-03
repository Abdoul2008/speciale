<?php

namespace App\Http\Controllers;

use App\Models\AffectArm;
use App\Models\AffectChargeur;
use App\Models\AffectMunition;
use App\Models\AffectSpecifique;
use App\Models\Arme;
use App\Models\Besoin;
use App\Models\Bon;
use App\Models\BonArmema;
use App\Models\BonArme;
use App\Models\BonChargeur;
use App\Models\BonMunition;
use App\Models\BonSpecifique;
use App\Models\Chargeur;
use App\Models\Informatique;
use App\Models\BesoinInformatique;
use App\Models\Message;
use App\Models\Transmission;
use App\Models\AffectationTransmission;
use App\Models\MaintenanceTransmission;
use App\Models\BesoinTransmission;
use App\Models\ClotureAnnee;
use App\Models\Panne;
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
        // ========================================
        // VÉRIFIER SI L'ANNÉE EN COURS EST CLÔTURÉE
        // ========================================
        $anneeCourante = Carbon::now()->year;
        $anneeClotureee = ClotureAnnee::where('annee', $anneeCourante)->exists();

        // Définir la période à afficher (année en cours uniquement si clôturée)
        $debutPeriode = $anneeClotureee ? Carbon::create($anneeCourante, 1, 1)->startOfYear() : null;
        $finPeriode = $anneeClotureee ? Carbon::now() : null;

        // ========================================
        // STATISTIQUES PARC AUTOMOBILE
        // ========================================

        $vehiculesRepares = DB::table('maintenances')
            ->join('suivi_maintenances', 'maintenances.id', '=', 'suivi_maintenances.maintenance_id')
            ->selectRaw("DISTINCT COALESCE(CAST(vehicule_id AS TEXT), chassis_maint) AS identifiant")
            ->where(function ($query) {
                $query->whereNotNull('vehicule_id')
                    ->orWhereNotNull('chassis_maint');
            })
            ->where('suivi_maintenances.suivie', 'réparé')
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
            // Parc Auto
            'totalVehicules' => Vehicule::count(),
            'vehiculesAffectes' => Vehicule::has('affectationActive')->count(),
            'vehiculesDisponibles' => Vehicule::whereDoesntHave('affectationActive')
                ->whereDoesntHave('bonsEnAttente')
                ->count(),
            'vehiculesEnBons' => Vehicule::has('bonsEnAttente')->count(),
            'vehiculesEnMaintenance' => $vehiculesEnMaintenance,
            'vehiculesActuellementEnMaintenance' => $vehiculesActuellementEnMaintenance,
            'totalConducteurs' => Conducteur::count(),
            'totalMaintenances' => Maintenance::count(),

            // Armement
            'totalArmes' => Arme::count(),
            'totalMunitions' => Munition::count(),
            'totalChargeurs' => Chargeur::count(),
            'totalSpecifiques' => Materielspecifique::count(),

            // Besoins & Demandes
            'totalBesoins' => Besoin::count(),
            'totalBesoinsArmement' => EtatbesoinArmema::count(),
            'totalBesoinsInformatiques' => BesoinInformatique::count(),
            'totalBons' => Bon::count(),

            // Bilan des états de besoins par statut - Véhicules
            'besoinsVehiculesValides' => Besoin::where(function($q) {
                $q->whereNull('type_besoin')->orWhere('type_besoin', '!=', 'casernement');
            })->whereIn('statut', ['valide', 'validé'])->count(),
            'besoinsVehiculesEnAttente' => Besoin::where(function($q) {
                $q->whereNull('type_besoin')->orWhere('type_besoin', '!=', 'casernement');
            })->where('statut', 'en_attente')->count(),
            'besoinsVehiculesEnCours' => Besoin::where(function($q) {
                $q->whereNull('type_besoin')->orWhere('type_besoin', '!=', 'casernement');
            })->where('statut', 'en_cours')->count(),
            'besoinsVehiculesRejetes' => Besoin::where(function($q) {
                $q->whereNull('type_besoin')->orWhere('type_besoin', '!=', 'casernement');
            })->where('statut', 'rejete')->count(),

            // Bilan des états de besoins par statut - Armement
            'besoinsArmementValides' => EtatbesoinArmema::whereIn('etat', ['valide', 'validé'])->count(),
            'besoinsArmementEnAttente' => EtatbesoinArmema::where('etat', 'en_attente')->count(),
            'besoinsArmementEnCours' => EtatbesoinArmema::where('etat', 'en_cours')->count(),
            'besoinsArmementRejetes' => EtatbesoinArmema::where('etat', 'rejete')->count(),

            // Bilan des états de besoins par statut - Informatiques
            'besoinsInformatiquesValides' => BesoinInformatique::whereIn('statut', ['valide', 'validé'])->count(),
            'besoinsInformatiquesEnAttente' => BesoinInformatique::where('statut', 'en_attente')->count(),
            'besoinsInformatiquesEnCours' => BesoinInformatique::where('statut', 'en_cours')->count(),
            'besoinsInformatiquesRejetes' => BesoinInformatique::where('statut', 'rejete')->count(),

            // Bilan des états de besoins par statut - Casernement
            'totalBesoinsCasernement' => Besoin::where('type_besoin', 'casernement')->distinct('libelle_etat_id')->count('libelle_etat_id'),
            'besoinsCasernementValides' => Besoin::where('type_besoin', 'casernement')->whereIn('statut', ['valide', 'validé'])->distinct('libelle_etat_id')->count('libelle_etat_id'),
            'besoinsCasernementEnAttente' => Besoin::where('type_besoin', 'casernement')->where('statut', 'en_attente')->distinct('libelle_etat_id')->count('libelle_etat_id'),
            'besoinsCasernementEnCours' => Besoin::where('type_besoin', 'casernement')->where('statut', 'en_cours')->distinct('libelle_etat_id')->count('libelle_etat_id'),
            'besoinsCasernementRejetes' => Besoin::where('type_besoin', 'casernement')->where('statut', 'rejete')->distinct('libelle_etat_id')->count('libelle_etat_id'),

            // Pannes Casernement
            'totalPannes' => Panne::count(),
            'pannesEnAttente' => Panne::where('statut', 'en_attente')->count(),
            'pannesEnCours' => Panne::where('statut', 'en_cours')->count(),
            'pannesResolues' => Panne::where('statut', 'resolu')->count(),

            // Utilisateurs
            'totalUsers' => User::count(),
            'totalActifs' => User::where('statut', 'A')->count(),
            'totalInactifs' => User::where('statut', 'I')->count(),
        ];

        // ========================================
        // ÉVOLUTIONS MENSUELLES
        // ========================================

        $statesQuery = DB::table('besoins')
            ->selectRaw('
                TO_CHAR(DATE_TRUNC(\'month\', created_at), \'YYYY-MM\') as mois,
                COUNT(*) as designations,
                SUM(prix_total) as montant_total
            ')
            ->whereIn('statut', ['valide', 'validé']);

        if ($anneeClotureee) {
            $statesQuery->whereBetween('created_at', [$debutPeriode, $finPeriode]);
        }

        $states = $statesQuery->groupByRaw('DATE_TRUNC(\'month\', created_at)')
            ->orderByRaw('DATE_TRUNC(\'month\', created_at) DESC')
            ->limit(6)
            ->get();

        $maxMontant = $states->max('montant_total') ?? 1;

        $stateArmemasQuery = EtatbesoinArmema::select(
            DB::raw("TO_CHAR(created_at, 'YYYY-MM') as mois"),
            DB::raw("COUNT(*) as designations"),
            DB::raw("SUM(prix_totalarme) as montant_total")
        )
        ->whereIn('etat', ['valide', 'validé']);

        if ($anneeClotureee) {
            $stateArmemasQuery->whereBetween('created_at', [$debutPeriode, $finPeriode]);
        }

        $stateArmemas = $stateArmemasQuery->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
        ->orderByDesc(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
        ->limit(6)
        ->get();

        $maxMontantArmement = $stateArmemas->max('montant_total') ?? 1;

        $stateInformatiquesQuery = BesoinInformatique::select(
            DB::raw("TO_CHAR(created_at, 'YYYY-MM') as mois"),
            DB::raw("COUNT(*) as designations"),
            DB::raw("SUM(prix_total_info) as montant_total")
        )
        ->whereIn('statut', ['valide', 'validé']);

        if ($anneeClotureee) {
            $stateInformatiquesQuery->whereBetween('created_at', [$debutPeriode, $finPeriode]);
        }

        $stateInformatiques = $stateInformatiquesQuery->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
        ->orderByDesc(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
        ->limit(6)
        ->get();

        $maxMontantInformatique = $stateInformatiques->max('montant_total') ?? 1;

        $stateTransmissionsQuery = BesoinTransmission::select(
            DB::raw("TO_CHAR(created_at, 'YYYY-MM') as mois"),
            DB::raw("COUNT(*) as designations"),
            DB::raw("SUM(prix_total) as montant_total")
        )
        ->whereIn('statut', ['valide', 'validé']);

        if ($anneeClotureee) {
            $stateTransmissionsQuery->whereBetween('created_at', [$debutPeriode, $finPeriode]);
        }

        $stateTransmissions = $stateTransmissionsQuery->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
        ->orderByDesc(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
        ->limit(6)
        ->get();

        $maxMontantTransmission = $stateTransmissions->max('montant_total') ?? 1;

        // États de besoins Casernement
        $stateCasernementsQuery = DB::table('besoins')
            ->selectRaw('
                TO_CHAR(DATE_TRUNC(\'month\', created_at), \'YYYY-MM\') as mois,
                COUNT(DISTINCT libelle_etat_id) as designations,
                SUM(prix_total) as montant_total
            ')
            ->where('type_besoin', 'casernement')
            ->whereIn('statut', ['valide', 'validé']);

        if ($anneeClotureee) {
            $stateCasernementsQuery->whereBetween('created_at', [$debutPeriode, $finPeriode]);
        }

        $stateCasernements = $stateCasernementsQuery->groupByRaw('DATE_TRUNC(\'month\', created_at)')
            ->orderByRaw('DATE_TRUNC(\'month\', created_at) DESC')
            ->limit(6)
            ->get();

        $maxMontantCasernement = $stateCasernements->max('montant_total') ?? 1;

        // ========================================
        // DERNIÈRES CONNEXIONS
        // ========================================

        $logins = UserLogin::with('user')
            ->whereBetween('logged_in_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->orderBy('logged_in_at', 'desc')
            ->paginate(5);

        // ========================================
        // STATISTIQUES UTILISATEURS
        // ========================================
        // ========================================
        // STATISTIQUES UTILISATEURS
        // ========================================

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

        // ========================================
        // BILAN ARMEMENT DÉTAILLÉ
        // ========================================

        // Armes en bon (distinctes, seulement actives)
        $armesEnBons = BonArme::where('is_active', true)->distinct('arme_id')->count('arme_id');

        // Chargeurs en bon (somme totale, seulement actifs)
        $chargeursEnBons = BonChargeur::where('is_active', true)->sum('quant_bonchargeur');

        // Munitions en bon (somme réelle, seulement actives)
        $munitionsEnBons = BonMunition::where('is_active', true)->sum('quant_reelmunition');

        // Matériel spécifique en bon (distincts, seulement actifs)
        $materielSpecifiqueEnBons = BonSpecifique::where('is_active', true)
            ->distinct('materielspecifique_id')
            ->count('materielspecifique_id');

        // Affectations
        $BilanAffectations = [
            'armesAffectees' => AffectArm::count(),
            'chargeursAffectes' => AffectChargeur::sum('quant_affectchargeur'),
            'munitionsAffectees' => AffectMunition::sum('quant_reelmunition'),
            'materielSpecifiqueAffecte' => AffectSpecifique::count(),
        ];

        // Fusionner bons et affectations pour affichage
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

        // ========================================
        // MESSAGERIE
        // ========================================

        $messagerie = [
            'totalMessages' => Message::count(),
            'messagesNonLus' => Message::whereNull('lu_at')->count(),
            'messagesEnvoyes' => Message::where('expediteur_id', auth()->id())->count(),
            'messagesRecus' => Message::where('destinataire_id', auth()->id())->count(),
        ];

        // ========================================
        // INFORMATIQUE
        // ========================================

        $informatique = [
            'totalMateriels' => Informatique::count(),
            'materielsFonctionnels' => Informatique::where('etat', 'Fonctionnel')->count(),
            'materielsEnPanne' => Informatique::where('etat', 'En panne')->count(),
            'materielsEnMaintenance' => Informatique::where('etat', 'En maintenance')->count(),
        ];

        // ========================================
        // PARC TRANSMISSION
        // ========================================

        $transmission = [
            'totalTransmissions' => Transmission::count(),
            'transmissionsDisponibles' => Transmission::whereDoesntHave('affectationActive')->count(),
            'transmissionsAffectees' => Transmission::has('affectationActive')->count(),
            'transmissionsEnMaintenance' => MaintenanceTransmission::where('statut', 'en_cours')->count(),
            'totalMaintenances' => MaintenanceTransmission::count(),
            'maintenancesEnCours' => MaintenanceTransmission::where('statut', 'en_cours')->count(),
            'maintenancesReparees' => MaintenanceTransmission::where('statut', 'repare')->count(),
            'maintenancesDeclassees' => MaintenanceTransmission::where('statut', 'declasse')->count(),
            'totalBesoinsTransmission' => BesoinTransmission::count(),
            'besoinsTransmissionValides' => BesoinTransmission::whereIn('statut', ['valide', 'validé'])->count(),
            'besoinsTransmissionEnAttente' => BesoinTransmission::where('statut', 'en_attente')->count(),
            'besoinsTransmissionEnCours' => BesoinTransmission::where('statut', 'en_cours')->count(),
            'besoinsTransmissionRejetes' => BesoinTransmission::where('statut', 'rejete')->count(),
        ];

        return view('layouts.dashboard.dashboard', compact(
            'stats',
            'states',
            'totalUsers',
            'BilanGeneral',
            'totalActifs',
            'totalInactifs',
            'growth',
            'maxMontant',
            'vehiculesRepares',
            'logins',
            'stateArmemas',
            'maxMontantArmement',
            'stateInformatiques',
            'maxMontantInformatique',
            'stateTransmissions',
            'maxMontantTransmission',
            'stateCasernements',
            'maxMontantCasernement',
            'messagerie',
            'informatique',
            'transmission'
        ));
    }
}
