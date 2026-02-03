<?php

namespace App\Http\Controllers\CDU;

use App\Http\Controllers\Controller;
use App\Models\Besoin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BesoinCasernementCDUController extends Controller
{
    /**
     * Liste des besoins casernement en attente de validation CDU
     */
    public function index(Request $request)
    {
        $query = Besoin::with(['service', 'users', 'panne'])
            ->where('type_besoin', 'casernement')
            ->orderBy('created_at', 'desc');

        // Filtre par statut (par défaut: en_attente)
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        } else {
            $query->where('statut', 'en_attente');
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        // Grouper par libelle_etat_id
        $allBesoins = $query->get();
        $groupedBesoins = $allBesoins->unique('libelle_etat_id');

        $perPage = 20;
        $currentPage = $request->get('page', 1);
        $besoins = new \Illuminate\Pagination\LengthAwarePaginator(
            $groupedBesoins->forPage($currentPage, $perPage),
            $groupedBesoins->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $services = \App\Models\Service::orderBy('nom')->get();

        return view('cdu.besoins-casernement.index', compact('besoins', 'services'));
    }

    /**
     * Afficher les détails pour validation
     */
    public function show($libelleEtatId)
    {
        $besoins = Besoin::with(['service', 'users', 'panne'])
            ->where('libelle_etat_id', $libelleEtatId)
            ->get();

        if ($besoins->isEmpty()) {
            abort(404);
        }

        $besoinGroupe = $besoins->first();

        return view('cdu.besoins-casernement.show', compact('besoins', 'besoinGroupe'));
    }

    /**
     * Valider, rejeter ou mettre en cours
     */
    public function valider(Request $request, $libelleEtatId)
    {
        $request->validate([
            'statut' => 'required|in:valide,rejete,en_cours',
            'motif_rejet' => 'required_if:statut,rejete|nullable|string',
        ]);

        try {
            DB::beginTransaction();

            Besoin::where('libelle_etat_id', $libelleEtatId)
                ->update([
                    'statut' => $request->statut,
                    'motif_rejet' => $request->motif_rejet,
                    'vu_cdu' => true,
                ]);

            DB::commit();

            $messages = [
                'valide' => 'État de besoin validé avec succès.',
                'rejete' => 'État de besoin rejeté.',
                'en_cours' => 'État de besoin mis en cours de traitement.',
            ];

            return back()->with('success', $messages[$request->statut]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }
}
