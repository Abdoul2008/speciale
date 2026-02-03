<?php

namespace App\Http\Controllers\CDU;

use App\Http\Controllers\Controller;
use App\Models\Besoin;
use App\Models\EtatbesoinArmema;
use App\Models\BesoinInformatique;
use App\Models\BesoinTransmission;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CDUController extends Controller
{
    /**
     * Afficher tous les états de besoins (Parc Auto, Armement, Informatique, Casernement)
     */
    public function index()
    {
        // Marquer tous les besoins non validés comme vus par le CDU
        Besoin::whereNotIn('statut', ['valide', 'validé'])
            ->where('vu_cdu', false)
            ->update(['vu_cdu' => true]);

        EtatbesoinArmema::whereNotIn('etat', ['valide', 'validé'])
            ->where('vu_cdu', false)
            ->update(['vu_cdu' => true]);

        BesoinInformatique::whereNotIn('statut', ['valide', 'validé'])
            ->where('vu_cdu', false)
            ->update(['vu_cdu' => true]);

        BesoinTransmission::whereNotIn('statut', ['valide', 'validé'])
            ->where('vu_cdu', false)
            ->update(['vu_cdu' => true]);

        // Récupérer les besoins du parc auto (NON validés, sauf casernement)
        $besoinsAuto = Besoin::with(['users.services'])
            ->where(function($q) {
                $q->whereNull('type_besoin')
                  ->orWhere('type_besoin', '!=', 'casernement');
            })
            ->whereNotIn('statut', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Auto';
                $besoin->identifiant = $besoin->libelle_etat_id;
                return $besoin;
            });

        // Récupérer les besoins casernement (NON validés)
        $besoinsCasernement = Besoin::with(['users.services', 'panne'])
            ->where('type_besoin', 'casernement')
            ->whereNotIn('statut', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Casernement';
                $besoin->identifiant = $besoin->libelle_etat_id;
                return $besoin;
            });

        // Récupérer les besoins du parc armement (NON validés)
        $besoinsArmement = EtatbesoinArmema::with(['users.services'])
            ->whereNotIn('etat', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Armement';
                $besoin->identifiant = $besoin->libelle_etatarme_id;
                // Uniformiser les noms de colonnes
                $besoin->libelle_etat_id = $besoin->libelle_etatarme_id;
                $besoin->libelle_etat = $besoin->libelle_etatarme;
                $besoin->numero_groupe = $besoin->numero_groupearme ?? null;
                return $besoin;
            });

        // Récupérer les besoins du parc informatique (NON validés)
        $besoinsInfo = BesoinInformatique::with(['users.services'])
            ->whereNotIn('statut', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Informatique';
                $besoin->identifiant = $besoin->libelle_etat_info_id;
                // Uniformiser les noms de colonnes
                $besoin->libelle_etat_id = $besoin->libelle_etat_info_id;
                $besoin->libelle_etat = $besoin->libelle_etat_info;
                $besoin->numero_groupe = $besoin->numero_groupe_info ?? null;
                return $besoin;
            });

        // Récupérer les besoins du parc transmission (NON validés)
        $besoinsTransmission = BesoinTransmission::with(['users.services'])
            ->whereNotIn('statut', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Transmission';
                $besoin->identifiant = $besoin->libelle_etat_id;
                return $besoin;
            });

        // Fusionner les cinq collections
        $allBesoins = $besoinsAuto->concat($besoinsCasernement)->concat($besoinsArmement)->concat($besoinsInfo)->concat($besoinsTransmission)
            ->sortByDesc('created_at');

        // Grouper par identifiant
        $groupedBesoins = $allBesoins->groupBy('libelle_etat_id');

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'CDU - États de besoins',
            'description' => 'Consultation de la liste des états de besoins (tous parcs) par le CDU',
        ]);

        return view('cdu.besoins.index', compact('groupedBesoins'));
    }

    /**
     * Afficher uniquement les états de besoins validés
     */
    public function valides()
    {
        // Récupérer les besoins du parc auto VALIDÉS (sauf casernement)
        $besoinsAuto = Besoin::with(['users.services'])
            ->where(function($q) {
                $q->whereNull('type_besoin')
                  ->orWhere('type_besoin', '!=', 'casernement');
            })
            ->whereIn('statut', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Auto';
                $besoin->identifiant = $besoin->libelle_etat_id;
                return $besoin;
            });

        // Récupérer les besoins casernement VALIDÉS
        $besoinsCasernement = Besoin::with(['users.services', 'panne'])
            ->where('type_besoin', 'casernement')
            ->whereIn('statut', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Casernement';
                $besoin->identifiant = $besoin->libelle_etat_id;
                return $besoin;
            });

        // Récupérer les besoins du parc armement VALIDÉS
        $besoinsArmement = EtatbesoinArmema::with(['users.services'])
            ->whereIn('etat', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Armement';
                $besoin->identifiant = $besoin->libelle_etatarme_id;
                // Uniformiser les noms de colonnes
                $besoin->libelle_etat_id = $besoin->libelle_etatarme_id;
                $besoin->libelle_etat = $besoin->libelle_etatarme;
                $besoin->numero_groupe = $besoin->numero_groupearme ?? null;
                return $besoin;
            });

        // Récupérer les besoins du parc informatique VALIDÉS
        $besoinsInfo = BesoinInformatique::with(['users.services'])
            ->whereIn('statut', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Informatique';
                $besoin->identifiant = $besoin->libelle_etat_info_id;
                // Uniformiser les noms de colonnes
                $besoin->libelle_etat_id = $besoin->libelle_etat_info_id;
                $besoin->libelle_etat = $besoin->libelle_etat_info;
                $besoin->numero_groupe = $besoin->numero_groupe_info ?? null;
                return $besoin;
            });

        // Récupérer les besoins du parc transmission VALIDÉS
        $besoinsTransmission = BesoinTransmission::with(['users.services'])
            ->whereIn('statut', ['valide', 'validé'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Transmission';
                $besoin->identifiant = $besoin->libelle_etat_id;
                return $besoin;
            });

        // Fusionner les cinq collections
        $allBesoins = $besoinsAuto->concat($besoinsCasernement)->concat($besoinsArmement)->concat($besoinsInfo)->concat($besoinsTransmission)
            ->sortByDesc('created_at');

        // Grouper par identifiant
        $groupedBesoins = $allBesoins->groupBy('libelle_etat_id');

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'CDU - États de besoins validés',
            'description' => 'Consultation de la liste des états de besoins validés par le CDU',
        ]);

        return view('cdu.besoins.valides', compact('groupedBesoins'));
    }

    /**
     * Afficher le détail d'un état de besoin
     */
    public function show($libelle_etat_id)
    {
        // Vérifier d'abord dans les besoins parc auto (hors casernement)
        $besoinsAuto = Besoin::where('libelle_etat_id', $libelle_etat_id)
            ->where(function($q) {
                $q->whereNull('type_besoin')
                  ->orWhere('type_besoin', '!=', 'casernement');
            })
            ->with(['users.services'])
            ->orderBy('created_at')
            ->get();

        // Vérifier dans les besoins casernement
        $besoinsCasernement = Besoin::where('libelle_etat_id', $libelle_etat_id)
            ->where('type_besoin', 'casernement')
            ->with(['users.services', 'panne'])
            ->orderBy('created_at')
            ->get();

        // Vérifier ensuite dans les besoins armement
        $besoinsArmement = EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etat_id)
            ->with(['users.services'])
            ->orderBy('created_at')
            ->get()
            ->map(function ($besoin) {
                // Uniformiser les noms de colonnes pour la vue
                $besoin->libelle_etat_id = $besoin->libelle_etatarme_id;
                $besoin->libelle_etat = $besoin->libelle_etatarme;
                $besoin->designation = $besoin->designationarme;
                $besoin->quantite = $besoin->quantitearme;
                $besoin->prix_unit = $besoin->prix_unitarme;
                $besoin->prix_total = $besoin->prix_totalarme;
                $besoin->observeB = $besoin->observeBarme ?? null;
                $besoin->numero_groupe = $besoin->numero_groupearme ?? null;
                $besoin->type_parc = 'Parc Armement';
                return $besoin;
            });

        // Vérifier dans les besoins informatique
        $besoinsInfo = BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_id)
            ->with(['users.services'])
            ->orderBy('created_at')
            ->get()
            ->map(function ($besoin) {
                // Uniformiser les noms de colonnes pour la vue
                $besoin->libelle_etat_id = $besoin->libelle_etat_info_id;
                $besoin->libelle_etat = $besoin->libelle_etat_info;
                $besoin->designation = $besoin->designation_info;
                $besoin->quantite = $besoin->quantite_info;
                $besoin->prix_unit = $besoin->prix_unit_info;
                $besoin->prix_total = $besoin->prix_total_info;
                $besoin->observeB = $besoin->observe_info ?? null;
                $besoin->numero_groupe = $besoin->numero_groupe_info ?? null;
                $besoin->type_parc = 'Parc Informatique';
                return $besoin;
            });

        // Vérifier dans les besoins transmission
        $besoinsTransmission = BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)
            ->with(['users.services'])
            ->orderBy('created_at')
            ->get()
            ->map(function ($besoin) {
                $besoin->type_parc = 'Parc Transmission';
                return $besoin;
            });

        // Fusionner les résultats
        $besoins = $besoinsAuto->concat($besoinsCasernement)->concat($besoinsArmement)->concat($besoinsInfo)->concat($besoinsTransmission);

        if ($besoins->isEmpty()) {
            abort(404);
        }

        // Déterminer le type de parc pour l'activité
        $typePasc = $besoinsAuto->isNotEmpty() ? 'Parc Auto' :
                    ($besoinsCasernement->isNotEmpty() ? 'Parc Casernement' :
                    ($besoinsArmement->isNotEmpty() ? 'Parc Armement' :
                    ($besoinsInfo->isNotEmpty() ? 'Parc Informatique' : 'Parc Transmission')));

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'CDU - États de besoins',
            'description' => 'Consultation du détail de l\'état de besoins ID : ' . $libelle_etat_id . ' (' . $typePasc . ')',
        ]);

        return view('cdu.besoins.show', compact('besoins'));
    }

    /**
     * Valider un état de besoin
     */
    public function valider(Request $request, $libelle_etat_id)
    {
        try {
            DB::beginTransaction();

            // Mettre à jour les besoins auto (hors casernement)
            $updatedAuto = Besoin::where('libelle_etat_id', $libelle_etat_id)
                ->where(function($q) {
                    $q->whereNull('type_besoin')
                      ->orWhere('type_besoin', '!=', 'casernement');
                })
                ->update(['statut' => 'valide']);

            // Mettre à jour les besoins casernement
            $updatedCasernement = Besoin::where('libelle_etat_id', $libelle_etat_id)
                ->where('type_besoin', 'casernement')
                ->update(['statut' => 'valide']);

            // Mettre à jour les besoins armement
            $updatedArmement = EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etat_id)
                ->update(['etat' => 'valide']);

            // Mettre à jour les besoins informatique
            $updatedInfo = BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_id)
                ->update(['statut' => 'valide']);

            // Mettre à jour les besoins transmission
            $updatedTransmission = BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)
                ->update(['statut' => 'valide']);

            $typePasc = $updatedAuto > 0 ? 'Parc Auto' : ($updatedArmement > 0 ? 'Parc Armement' : ($updatedInfo > 0 ? 'Parc Informatique' : 'Parc Transmission'));

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'CDU - États de besoins',
                'description' => 'Validation de l\'état de besoins ID : ' . $libelle_etat_id . ' (' . $typePasc . ') par le CDU',
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'État de besoins validé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    /**
     * Rejeter un état de besoin avec commentaire
     */
    public function rejeter(Request $request, $libelle_etat_id)
    {
        $validated = $request->validate([
            'motif_rejet' => 'required|string|min:10|max:200',
        ], [
            'motif_rejet.required' => 'Le motif de rejet est obligatoire.',
            'motif_rejet.min' => 'Le motif doit contenir au moins 10 caractères.',
            'motif_rejet.max' => 'Le motif ne peut pas dépasser 200 caractères.',
        ]);

        try {
            DB::beginTransaction();

            // Mettre à jour les besoins auto (hors casernement)
            $updatedAuto = Besoin::where('libelle_etat_id', $libelle_etat_id)
                ->where(function($q) {
                    $q->whereNull('type_besoin')
                      ->orWhere('type_besoin', '!=', 'casernement');
                })
                ->update([
                    'statut' => 'rejete',
                    'motif_rejet' => $validated['motif_rejet']
                ]);

            // Mettre à jour les besoins casernement
            $updatedCasernement = Besoin::where('libelle_etat_id', $libelle_etat_id)
                ->where('type_besoin', 'casernement')
                ->update([
                    'statut' => 'rejete',
                    'motif_rejet' => $validated['motif_rejet']
                ]);

            // Mettre à jour les besoins armement
            $updatedArmement = EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etat_id)
                ->update([
                    'etat' => 'rejete',
                    'observeBarme' => $validated['motif_rejet']
                ]);

            // Mettre à jour les besoins informatique
            $updatedInfo = BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_id)
                ->update([
                    'statut' => 'rejete',
                    'motif_rejet' => $validated['motif_rejet']
                ]);

            // Mettre à jour les besoins transmission
            $updatedTransmission = BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)
                ->update([
                    'statut' => 'rejete',
                    'motif_rejet' => $validated['motif_rejet']
                ]);

            $typePasc = $updatedAuto > 0 ? 'Parc Auto' : ($updatedArmement > 0 ? 'Parc Armement' : ($updatedInfo > 0 ? 'Parc Informatique' : 'Parc Transmission'));

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'CDU - États de besoins',
                'description' => 'Rejet de l\'état de besoins ID : ' . $libelle_etat_id . ' (' . $typePasc . ') par le CDU',
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'État de besoins rejeté avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    /**
     * Mettre en cours un état de besoin
     */
    public function mettre_en_cours($libelle_etat_id)
    {
        try {
            DB::beginTransaction();

            // Mettre à jour les besoins auto (hors casernement)
            $updatedAuto = Besoin::where('libelle_etat_id', $libelle_etat_id)
                ->where(function($q) {
                    $q->whereNull('type_besoin')
                      ->orWhere('type_besoin', '!=', 'casernement');
                })
                ->update(['statut' => 'en_cours']);

            // Mettre à jour les besoins casernement
            $updatedCasernement = Besoin::where('libelle_etat_id', $libelle_etat_id)
                ->where('type_besoin', 'casernement')
                ->update(['statut' => 'en_cours']);

            // Mettre à jour les besoins armement
            $updatedArmement = EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etat_id)
                ->update(['etat' => 'en_cours']);

            // Mettre à jour les besoins informatique
            $updatedInfo = BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_id)
                ->update(['statut' => 'en_cours']);

            $typePasc = $updatedAuto > 0 ? 'Parc Auto' :
                        ($updatedCasernement > 0 ? 'Parc Casernement' :
                        ($updatedArmement > 0 ? 'Parc Armement' : 'Parc Informatique'));

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'CDU - États de besoins',
                'description' => 'Mise en cours de l\'état de besoins ID : ' . $libelle_etat_id . ' (' . $typePasc . ') par le CDU',
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'État de besoins mis en cours avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }
}
