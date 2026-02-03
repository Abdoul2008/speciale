<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClotureAnnee;
use App\Models\Besoin;
use App\Models\EtatbesoinArmema;
use App\Models\BesoinInformatique;
use App\Models\BesoinTransmission;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ClotureAnneeController extends Controller
{
    /**
     * Afficher la page de clôture
     */
    public function index()
    {
        $anneeCourante = Carbon::now()->year;
        $dernieresClotures = ClotureAnnee::with('cloturePar')
            ->orderBy('annee', 'desc')
            ->paginate(10);

        // Vérifier si l'année en cours est déjà clôturée
        $anneeDejaClotureee = ClotureAnnee::where('annee', $anneeCourante)->exists();

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'Consultation clôtures',
            'description' => 'Consultation de la page de clôture des années',
        ]);

        return view('tresorerie.cloture.index', compact('dernieresClotures', 'anneeCourante', 'anneeDejaClotureee'));
    }

    /**
     * Afficher le formulaire de clôture avec prévisualisation
     */
    public function create()
    {
        $anneeCourante = Carbon::now()->year;
        $anneeACloturer = $anneeCourante - 1;

        // Vérifier si l'année est déjà clôturée
        if (ClotureAnnee::where('annee', $anneeACloturer)->exists()) {
            return redirect()->route('cloture-annee.index')
                ->with('error', "L'année {$anneeACloturer} est déjà clôturée.");
        }

        // Récupérer les statistiques de l'année à clôturer
        $statsPreview = $this->getStatsAnnee($anneeACloturer);

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'Formulaire clôture',
            'description' => "Accès au formulaire de clôture pour l'année {$anneeACloturer}",
        ]);

        return view('tresorerie.cloture.create', compact('anneeACloturer', 'statsPreview'));
    }

    /**
     * Clôturer l'année
     */
    public function store(Request $request)
    {
        $request->validate([
            'annee' => 'required|integer',
            'commentaire' => 'nullable|string|max:1000'
        ]);

        $annee = $request->annee;

        // Vérifier si déjà clôturée
        if (ClotureAnnee::where('annee', $annee)->exists()) {
            return redirect()->route('cloture-annee.index')
                ->with('error', "L'année {$annee} est déjà clôturée.");
        }

        DB::beginTransaction();
        try {
            // Récupérer toutes les statistiques de l'année
            $stats = $this->getStatsAnnee($annee);

            // Créer la clôture
            $cloture = ClotureAnnee::create([
                'annee' => $annee,
                'date_cloture' => now(),
                'cloture_par' => Auth::id(),
                'stats_vehicules' => $stats['vehicules'],
                'stats_armement' => $stats['armement'],
                'stats_informatique' => $stats['informatique'],
                'stats_transmission' => $stats['transmission'],
                'besoins_mensuels' => $stats['besoins_mensuels'],
                'commentaire' => $request->commentaire
            ]);

            Activity::create([
                'user_id' => Auth::id(),
                'action' => 'Clôture année',
                'description' => "Clôture de l'année {$annee} effectuée avec succès",
            ]);

            DB::commit();

            return redirect()->route('cloture-annee.index')
                ->with('success', "L'année {$annee} a été clôturée avec succès.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la clôture : ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Afficher les détails d'une année clôturée
     */
    public function show($id)
    {
        $cloture = ClotureAnnee::with('cloturePar')->findOrFail($id);

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'Consultation archive',
            'description' => "Consultation de l'archive de l'année {$cloture->annee}",
        ]);

        return view('tresorerie.cloture.show', compact('cloture'));
    }

    /**
     * Suivi des années clôturées
     */
    public function suivi()
    {
        $clotures = ClotureAnnee::with('cloturePar')
            ->orderBy('annee', 'desc')
            ->get();

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'Suivi clôtures',
            'description' => 'Consultation du suivi des années clôturées',
        ]);

        return view('tresorerie.cloture.suivi', compact('clotures'));
    }

    /**
     * Exporter une clôture en PDF
     */
    public function exportPdf($id)
    {
        $cloture = ClotureAnnee::with('cloturePar')->findOrFail($id);

        // Préparer les données mensuelles
        $besoins = $cloture->besoins_mensuels;
        $vehicules = collect($besoins['vehicules'] ?? [])->keyBy('mois');
        $armement = collect($besoins['armement'] ?? [])->keyBy('mois');
        $informatique = collect($besoins['informatique'] ?? [])->keyBy('mois');
        $transmission = collect($besoins['transmission'] ?? [])->keyBy('mois');

        $mois = $vehicules->keys()
            ->merge($armement->keys())
            ->merge($informatique->keys())
            ->merge($transmission->keys())
            ->unique()
            ->sort();

        $data = [
            'cloture' => $cloture,
            'vehicules' => $vehicules,
            'armement' => $armement,
            'informatique' => $informatique,
            'transmission' => $transmission,
            'mois' => $mois
        ];

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'Export PDF clôture',
            'description' => "Export PDF de l'archive de l'année {$cloture->annee}",
        ]);

        $pdf = Pdf::loadView('tresorerie.cloture.pdf', $data);
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download("cloture_annee_{$cloture->annee}.pdf");
    }

    /**
     * Récupérer les statistiques d'une année
     */
    private function getStatsAnnee($annee)
    {
        $debutAnnee = Carbon::create($annee, 1, 1)->startOfYear();
        $finAnnee = Carbon::create($annee, 12, 31)->endOfYear();

        // Besoins Véhicules
        $besoinsVehicules = Besoin::whereBetween('created_at', [$debutAnnee, $finAnnee])
            ->whereIn('statut', ['valide', 'validé'])
            ->select(
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as mois"),
                DB::raw("COUNT(*) as nombre"),
                DB::raw("SUM(prix_total) as montant")
            )
            ->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
            ->get();

        // Besoins Armement
        $besoinsArmement = EtatbesoinArmema::whereBetween('created_at', [$debutAnnee, $finAnnee])
            ->whereIn('etat', ['valide', 'validé'])
            ->select(
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as mois"),
                DB::raw("COUNT(*) as nombre"),
                DB::raw("SUM(prix_totalarme) as montant")
            )
            ->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
            ->get();

        // Besoins Informatique
        $besoinsInformatique = BesoinInformatique::whereBetween('created_at', [$debutAnnee, $finAnnee])
            ->whereIn('statut', ['valide', 'validé'])
            ->select(
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as mois"),
                DB::raw("COUNT(*) as nombre"),
                DB::raw("SUM(prix_total_info) as montant")
            )
            ->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
            ->get();

        // Besoins Transmission
        $besoinsTransmission = BesoinTransmission::whereBetween('created_at', [$debutAnnee, $finAnnee])
            ->whereIn('statut', ['valide', 'validé'])
            ->select(
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as mois"),
                DB::raw("COUNT(*) as nombre"),
                DB::raw("SUM(prix_total) as montant")
            )
            ->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
            ->get();

        return [
            'vehicules' => [
                'total_nombre' => $besoinsVehicules->sum('nombre'),
                'total_montant' => $besoinsVehicules->sum('montant'),
            ],
            'armement' => [
                'total_nombre' => $besoinsArmement->sum('nombre'),
                'total_montant' => $besoinsArmement->sum('montant'),
            ],
            'informatique' => [
                'total_nombre' => $besoinsInformatique->sum('nombre'),
                'total_montant' => $besoinsInformatique->sum('montant'),
            ],
            'transmission' => [
                'total_nombre' => $besoinsTransmission->sum('nombre'),
                'total_montant' => $besoinsTransmission->sum('montant'),
            ],
            'besoins_mensuels' => [
                'vehicules' => $besoinsVehicules->toArray(),
                'armement' => $besoinsArmement->toArray(),
                'informatique' => $besoinsInformatique->toArray(),
                'transmission' => $besoinsTransmission->toArray(),
            ]
        ];
    }
}
