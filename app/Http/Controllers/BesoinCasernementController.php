<?php

namespace App\Http\Controllers;

use App\Models\Besoin;
use App\Models\Service;
use App\Models\Panne;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BesoinCasernementController extends Controller
{
    /**
     * Liste des états de besoins casernement
     */
    public function index(Request $request)
    {
        $query = Besoin::with(['service', 'users', 'panne'])
            ->where('type_besoin', 'casernement')
            ->orderBy('created_at', 'desc');

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        // Grouper par libelle_etat_id pour éviter les doublons
        $allBesoins = $query->get();
        $groupedBesoins = $allBesoins->unique('libelle_etat_id');

        // Pagination manuelle
        $perPage = 20;
        $currentPage = $request->get('page', 1);
        $besoins = new \Illuminate\Pagination\LengthAwarePaginator(
            $groupedBesoins->forPage($currentPage, $perPage),
            $groupedBesoins->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $services = Service::orderBy('nom')->get();

        return view('besoins-casernement.index', compact('besoins', 'services'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $services = Service::orderBy('nom')->get();

        // Récupérer les IDs des pannes déjà liées à des besoins
        $pannesUtilisees = Besoin::where('type_besoin', 'casernement')
            ->whereNotNull('panne_id')
            ->pluck('panne_id')
            ->unique()
            ->toArray();

        // Récupérer uniquement les pannes non utilisées
        $pannes = Panne::where(function($query) {
                $query->where('statut', 'en_attente')
                      ->orWhere('statut', 'en_cours');
            })
            ->whereNotIn('id', $pannesUtilisees)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('besoins-casernement.create', compact('services', 'pannes'));
    }

    /**
     * Enregistrer un nouvel état de besoin casernement
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'libelle_etat' => 'required|string|max:255',
            'panne_id' => 'nullable|exists:pannes,id',
            'observeB' => 'nullable|string',
            'articles' => 'required|array|min:1',
            'articles.*.designation' => 'required|string',
            'articles.*.quantite' => 'required|integer|min:1',
            'articles.*.prix_unit' => 'required|numeric|min:0',
        ]);

        // Vérifier si la panne est déjà utilisée
        if ($request->filled('panne_id')) {
            $panneUtilisee = Besoin::where('type_besoin', 'casernement')
                ->where('panne_id', $request->panne_id)
                ->exists();

            if ($panneUtilisee) {
                return back()->withInput()
                    ->with('error', 'Cette panne est déjà liée à un autre état de besoin casernement.');
            }
        }

        try {
            DB::beginTransaction();

            // Générer un identifiant unique pour le groupe
            $libelleEtatId = Str::uuid()->toString();

            // Générer le numéro de groupe
            $lastBesoin = Besoin::where('type_besoin', 'casernement')
                ->orderBy('created_at', 'desc')
                ->first();

            $numeroGroupe = $lastBesoin
                ? 'BC-' . str_pad((intval(substr($lastBesoin->numero_groupe, 3)) + 1), 5, '0', STR_PAD_LEFT)
                : 'BC-00001';

            // Créer les articles
            foreach ($request->articles as $article) {
                Besoin::create([
                    'user_id' => Auth::id(),
                    'service_id' => $request->service_id,
                    'panne_id' => $request->panne_id,
                    'type_besoin' => 'casernement',
                    'libelle_etat' => $request->libelle_etat,
                    'libelle_etat_id' => $libelleEtatId,
                    'numero_groupe' => $numeroGroupe,
                    'designation' => $article['designation'],
                    'quantite' => $article['quantite'],
                    'prix_unit' => $article['prix_unit'],
                    'prix_total' => $article['quantite'] * $article['prix_unit'],
                    'observeB' => $request->observeB,
                    'statut' => 'en_attente',
                    'vu_cdu' => false,
                ]);
            }

            DB::commit();

            return redirect()->route('utilisateur.besoins-casernement.index')
                ->with('success', 'État de besoin casernement créé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erreur lors de la création : ' . $e->getMessage());
        }
    }

    /**
     * Afficher les détails d'un état de besoin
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

        return view('besoins-casernement.show', compact('besoins', 'besoinGroupe'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit($libelleEtatId)
    {
        $besoins = Besoin::where('libelle_etat_id', $libelleEtatId)->get();

        if ($besoins->isEmpty()) {
            abort(404);
        }

        $besoinGroupe = $besoins->first();

        // Ne permettre la modification que si en attente
        if ($besoinGroupe->statut !== 'en_attente') {
            return redirect()->route('utilisateur.besoins-casernement.show', $libelleEtatId)
                ->with('error', 'Impossible de modifier un besoin qui n\'est pas en attente.');
        }

        $services = Service::orderBy('nom')->get();

        // Récupérer les IDs des pannes déjà liées à d'autres besoins (sauf le besoin actuel)
        $pannesUtilisees = Besoin::where('type_besoin', 'casernement')
            ->whereNotNull('panne_id')
            ->where('libelle_etat_id', '!=', $libelleEtatId)
            ->pluck('panne_id')
            ->unique()
            ->toArray();

        // Récupérer les pannes disponibles + la panne actuelle si elle existe
        $pannes = Panne::where(function($query) use ($besoinGroupe) {
                $query->where(function($q) {
                    $q->where('statut', 'en_attente')
                      ->orWhere('statut', 'en_cours');
                });
                if ($besoinGroupe->panne_id) {
                    $query->orWhere('id', $besoinGroupe->panne_id);
                }
            })
            ->whereNotIn('id', $pannesUtilisees)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('besoins-casernement.edit', compact('besoins', 'besoinGroupe', 'services', 'pannes'));
    }

    /**
     * Mettre à jour un état de besoin
     */
    public function update(Request $request, $libelleEtatId)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'libelle_etat' => 'required|string|max:255',
            'panne_id' => 'nullable|exists:pannes,id',
            'observeB' => 'nullable|string',
            'articles' => 'required|array|min:1',
            'articles.*.designation' => 'required|string',
            'articles.*.quantite' => 'required|integer|min:1',
            'articles.*.prix_unit' => 'required|numeric|min:0',
        ]);

        // Vérifier si la panne est déjà utilisée par un autre besoin
        if ($request->filled('panne_id')) {
            $panneUtilisee = Besoin::where('type_besoin', 'casernement')
                ->where('panne_id', $request->panne_id)
                ->where('libelle_etat_id', '!=', $libelleEtatId)
                ->exists();

            if ($panneUtilisee) {
                return back()->withInput()
                    ->with('error', 'Cette panne est déjà liée à un autre état de besoin casernement.');
            }
        }

        try {
            DB::beginTransaction();

            // Vérifier le statut
            $firstBesoin = Besoin::where('libelle_etat_id', $libelleEtatId)->first();
            if (!$firstBesoin || $firstBesoin->statut !== 'en_attente') {
                return back()->with('error', 'Impossible de modifier cet état de besoin.');
            }

            // Supprimer les anciens articles
            Besoin::where('libelle_etat_id', $libelleEtatId)->delete();

            // Créer les nouveaux articles
            foreach ($request->articles as $article) {
                Besoin::create([
                    'user_id' => $firstBesoin->user_id,
                    'service_id' => $request->service_id,
                    'panne_id' => $request->panne_id,
                    'type_besoin' => 'casernement',
                    'libelle_etat' => $request->libelle_etat,
                    'libelle_etat_id' => $libelleEtatId,
                    'numero_groupe' => $firstBesoin->numero_groupe,
                    'designation' => $article['designation'],
                    'quantite' => $article['quantite'],
                    'prix_unit' => $article['prix_unit'],
                    'prix_total' => $article['quantite'] * $article['prix_unit'],
                    'observeB' => $request->observeB,
                    'statut' => 'en_attente',
                    'vu_cdu' => false,
                ]);
            }

            DB::commit();

            return redirect()->route('utilisateur.besoins-casernement.show', $libelleEtatId)
                ->with('success', 'État de besoin modifié avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Erreur lors de la modification : ' . $e->getMessage());
        }
    }

    /**
     * Supprimer un état de besoin
     */
    public function destroy($libelleEtatId)
    {
        try {
            DB::beginTransaction();

            $besoins = Besoin::where('libelle_etat_id', $libelleEtatId)->get();

            if ($besoins->isEmpty()) {
                return back()->with('error', 'État de besoin introuvable.');
            }

            // Vérifier le statut
            if ($besoins->first()->statut !== 'en_attente') {
                return back()->with('error', 'Impossible de supprimer un besoin qui n\'est pas en attente.');
            }

            // Supprimer tous les articles
            Besoin::where('libelle_etat_id', $libelleEtatId)->delete();

            DB::commit();

            return redirect()->route('utilisateur.besoins-casernement.index')
                ->with('success', 'État de besoin supprimé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Imprimer un état de besoin casernement
     */
    public function print($libelleEtatId)
    {
        $besoins = Besoin::with(['users.services', 'panne'])
            ->where('libelle_etat_id', $libelleEtatId)
            ->where('type_besoin', 'casernement')
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('utilisateur.besoins-casernement.index')
                ->with('error', 'État de besoin non trouvé.');
        }

        $initiales = \App\Models\Initiale::first();

        return view('besoins-casernement.print', compact('besoins', 'initiales'));
    }
}
