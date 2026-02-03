<?php

namespace App\Http\Controllers\utilisateur;

use App\Models\Arme;
use App\Models\Chargeur;
use App\Models\Munition;
use App\Models\Affectarme;
use Illuminate\Http\Request;
use App\Models\MunitionCompte;
use App\Models\Materielspecifique;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreAffectarmeRequest;
use App\Http\Requests\UpdateAffectarmeRequest;
use App\Models\Activity;
use App\Models\AffectArm;
use App\Models\AffectChargeur;
use App\Models\AffectMunition;
use App\Models\AffectSpecifique;
use App\Models\AffectAccessoire;
use App\Models\Accessoire;
use App\Models\Grade;
use App\Models\Initiale;
use App\Models\ReintegrerArme;
use App\Models\ReintegrerChargeur;
use App\Models\ReintegrerMunition;
use App\Models\ReintegrerSpecifique;

class AffectarmeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $affectarmes = Affectarme::with(['armes', 'chargeurs', 'munitions', 'materielspecifiques', 'accessoires', 'creator'])->get();

        // $affectarmes = AffectArme::all();
        return view('utilisateur.affectarmes.index', compact('affectarmes'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $userId = Auth::id();

         $affectarmes = Affectarme::with(['armes', 'chargeurs', 'munitions', 'materielspecifiques', 'accessoires', 'creator'])
        ->where('created_by', $userId)
        ->get();
        $chargeurs = Chargeur::all();
        $armes = Arme::whereNotIn('id', function ($query) {
            $query->select('arme_id')
                ->from('bon_arme')
                ->where('is_active', true);
        })
        ->whereNotIn('id', function ($query) {
            $query->select('arme_id')
                ->from('affect_arms');
        })
        ->get();
        // $armes = Arme::whereNotIn('id', $armesAffectees)->get(); // Armes non affectées
        $grades = Grade::all();
        $munitions = Munition::with(['categorie', 'calibrecat'])->get();
        $munitioncomptes = MunitionCompte::all();
        $materielspecifiques = Materielspecifique::whereNotIn('id', function ($query) {
            $query->select('materielspecifique_id')
                ->from('bon_specifique')
                ->where('is_active', true);
        })
            ->whereNotIn('id', function ($query) {
            $query->select('materielspecifique_id')
                ->from('affect_specifiques');
        })
        ->get();
        $accessoires = Accessoire::all();
        // $specifiqueAffectees = AffectSpecifique::pluck('materielspecifique_id')->toArray(); // Liste des armes déjà affectées
        // $materielspecifiques = Materielspecifique::whereNotIn('id', $specifiqueAffectees)->get(); // Armes non affectées
        return view('utilisateur.affectarmes.create', compact('affectarmes', 'chargeurs',  'armes', 'grades', 'munitions', 'materielspecifiques', 'munitioncomptes', 'accessoires'));
    }

    public function getComptes($id)
{
    $munition = Munition::with('munitionComptes')->find($id);

    if (!$munition) {
        return response()->json([]);
    }

    return response()->json($munition->munitionComptes);
}



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation de base (tu peux améliorer selon tes besoins)
        $request->validate([
            'inco_affect' => 'required|string|max:255',
            'nom_prenomaffect' => 'required|string|max:255',
            'grade_id' => 'required|exists:grades,id',
            'service_affect' => 'required|string|max:255',
            'date_affect' => 'required|date',
        ]);

    // ✅ Génération automatique du numéro d'ordre
    $dernier = AffectArme::orderBy('id', 'desc')->first();

    if ($dernier && preg_match('#Arme-(\d+)#', $dernier->ordre, $matches)) {
        $dernierNumero = (int)$matches[1];
        $nouveauNumero = $dernierNumero + 1;
    } else {
        $nouveauNumero = 1;
    }

    $numeroOrdre = 'Arme-' . str_pad($nouveauNumero, 4, '0', STR_PAD_LEFT);
        // 2. Création de l'affectation principale
        $affectarme = Affectarme::create([
            'ordre' => $numeroOrdre,
            'inco_affect' => $request->inco_affect,
            'nom_prenomaffect' => $request->nom_prenomaffect,
            'grade_id' => $request->grade_id,
            'service_affect' => $request->service_affect,
            'date_affect' => $request->date_affect,
            'obs_affect' => $request->obs_affect,
            'created_by' => auth()->id(),
        ]);

        // 3. Affectation Arme
        if ($request->has('armes')) {
            foreach ($request->armes as $armeId) {
                AffectArm::create([
                    'affectarme_id' => $affectarme->id,
                    'arme_id' => $armeId,
                    'date_affectarms' => now(),
                ]);
            }
        }

        // 4. Affectation Munition
        if ($request->has('munition_id') && $request->filled('quant_affectmunition')) {
            // Récupère l'unité de gestion
            $compte = MunitionCompte::where('munition_id', $request->munition_id)
                                    ->where('id', $request->munition_compte_id)
                                    ->first();

            if ($compte) {
                // Calcule le total à décompter selon l’unité (ex: 2 caisses × 1000 = 2000 unités)
                $quantiteTotal = $request->quant_affectmunition * $compte->nombre;

                // Récupère la munition concernée
                $munition = Munition::find($request->munition_id);

                if ($munition && $munition->quant_munition >= $quantiteTotal) {
                    // Crée l'affectation
                    AffectMunition::create([
                        'affectarme_id' => $affectarme->id,
                        'munition_id' => $request->munition_id,
                        'munition_compte_id' => $request->munition_compte_id,
                        'quant_affectmunition' => $request->quant_affectmunition,
                        'quant_reelmunition' => $quantiteTotal,
                        'date_affectmunition' => now(),
                    ]);

                    // Décompte la quantité
                    $munition->quant_munition -= $quantiteTotal;
                    $munition->save();
                } else {
                    return back()->with('error', 'Stock de munition insuffisant pour cette affectation.');
                }
            } else {
                return back()->with('error', 'Unité de gestion de munition introuvable.');
            }
        }

        // 5. Affectation Chargeur
        if ($request->has('chargeurs') && $request->filled('quant_affectchargeur')) {
            foreach ($request->chargeurs as $chargeurId) {
                // Récupération du chargeur
                $chargeur = Chargeur::find($chargeurId);

                if ($chargeur && $chargeur->quant_chargeur >= $request->quant_affectchargeur) {
                    // Création de l'affectation
                    AffectChargeur::create([
                        'affectarme_id' => $affectarme->id,
                        'chargeur_id' => $chargeurId,
                        'quant_affectchargeur' => $request->quant_affectchargeur,
                        'date_affectchargeur' => now(),
                    ]);

                    // Mise à jour du stock : soustraction
                    $chargeur->quant_chargeur -= $request->quant_affectchargeur;
                    $chargeur->save();
                } else {
                    // Gestion si stock insuffisant
                    return back()->with('error', "Quantité insuffisante pour le chargeur ID $chargeurId");
                }
            }
        }

        // 6. Affectation Matériels Spécifiques
        if ($request->has('materielspecifiques')) {
            foreach ($request->materielspecifiques as $specifiqueId) {
                AffectSpecifique::create([
                    'affectarme_id' => $affectarme->id,
                    'materielspecifique_id' => $specifiqueId,
                    'date_affectspecifique' => now(),
                ]);
            }
        }

        // 7. Affectation Accessoires
        if ($request->has('accessoires')) {
            foreach ($request->accessoires as $accessoireData) {
                if (isset($accessoireData['id']) && isset($accessoireData['quantite'])) {
                    $accessoire = Accessoire::find($accessoireData['id']);

                    if ($accessoire && $accessoire->quantite_access >= $accessoireData['quantite']) {
                        // Création de l'affectation accessoire
                        AffectAccessoire::create([
                            'affectarme_id' => $affectarme->id,
                            'accessoire_id' => $accessoireData['id'],
                            'quant_affectaccessoire' => $accessoireData['quantite'],
                            'date_affectaccessoire' => now(),
                        ]);

                        // Décompte du stock
                        $accessoire->quantite_access -= $accessoireData['quantite'];
                        $accessoire->save();
                    } else {
                        return back()->with('error', "Stock insuffisant pour l'accessoire {$accessoire->nom_access}");
                    }
                }
            }
        }
            // 8. Tracer l'activité
            Activity::create([
                'user_id'    => auth()->id(),
                'action'     => 'Création d\'une affectation d\'arme',
                'description'=> "L'utilisateur a créé l'affectation {$affectarme->ordre} pour {$affectarme->nom_prenomaffect}",
            ]);
        return redirect()->route('utilisateur.affectarmes.create')
            ->with('success', 'Affectation enregistrée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $affectarme = Affectarme::with(['affectarm', 'affectchargeur', 'affectmunition', 'affectspecifique', 'affectaccessoire'])->findOrFail($id);
        // Trace l'activité
    Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Consultation d\'une affectation d\'arme',
        'description'=> "L'utilisateur a consulté l'affectation {$affectarme->ordre}",
    ]);
    return view('utilisateur.affectarmes.show', compact('affectarme'));
    }

    public function show1($id)
    {
          $affectation = Affectarme::with([
        'grade',
        'armes', 'armes.calibres',
        'munitions',
        'chargeurs', 'chargeurs.calibre',
        'materielspecifiques',
        'accessoires',
        'reintegrationsArmes.arme',
        'reintegrationsMunitions.munition',
        'reintegrationsChargeurs.chargeur.calibre',
        'reintegrationsSpecifiques.materielspecifique'
    ])->findOrFail($id);
            Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Ouverture du formulaire de réintegration d\'une affectation',
        'description'=> "L'utilisateur à réintegrer l'affectation",
    ]);
        return view('utilisateur.affectarmes.show1', compact('affectation'));
    }
    /**
     * Show the form for editing the specified resource.
     */
public function edit(Affectarme $affectation)
{
    // Charger les relations nécessaires
    $affectation->load(['armes', 'materielspecifiques', 'chargeurs', 'munitions']);

    // Récupération des listes pour les select
    $grades = Grade::all();
    $munitions = Munition::with(['categorie', 'calibrecat'])->get();
    $munitioncomptes = MunitionCompte::all();

    // Tu peux également ajouter les armes, chargeurs, etc. si la vue en a besoin
    // $armes = Arme::all();
    $armes = Arme::whereNotIn('id', function ($query) {
            $query->select('arme_id')
                ->from('bon_arme')
                ->where('is_active', true);
        })
        ->whereNotIn('id', function ($query) {
            $query->select('arme_id')
                ->from('affect_arms');
        })
        ->get();
    $chargeurs = Chargeur::all();
    $materielspecifiques = Materielspecifique::whereNotIn('id', function ($query) {
            $query->select('materielspecifique_id')
                ->from('bon_specifique')
                ->where('is_active', true);
        })
            ->whereNotIn('id', function ($query) {
            $query->select('materielspecifique_id')
                ->from('affect_specifiques');
        })
        ->get();
    // $materielspecifiques = MaterielSpecifique::all();
    $munition_comptes = MunitionCompte::all();
    $accessoires = Accessoire::all();
    Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Ouverture du formulaire d\'édition d\'une affectation',
        'description'=> "L'utilisateur a ouvert le formulaire pour l'affectation {$affectation->ordre}",
    ]);
    return view('utilisateur.affectarmes.edit', compact(
        'affectation', 'grades', 'munitions', 'munitioncomptes',
        'armes', 'chargeurs', 'materielspecifiques', 'munition_comptes', 'accessoires'
    ));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Affectarme $affectarme)
{
    // Validation
    $request->validate([
        'inco_affect' => 'required|string|max:255',
        'nom_prenomaffect' => 'required|string|max:255',
        'grade_id' => 'required|exists:grades,id',
        'service_affect' => 'required|string|max:255',
        'date_affect' => 'required|date',
        'munition_id' => 'nullable|exists:munitions,id',
        'munition_compte_id' => 'nullable|exists:munition_comptes,id',
        'quant_affectmunition' => 'nullable|integer|min:0',
        'chargeurs' => 'nullable|array',
        'chargeurs.*' => 'exists:chargeurs,id',
        'quant_affectchargeur' => 'nullable|integer|min:0',
        'armes' => 'nullable|array',
        'armes.*' => 'exists:armes,id',
        'materielspecifiques' => 'nullable|array',
        'materielspecifiques.*' => 'exists:materielspecifiques,id',
    ]);

    // Mise à jour des champs principaux
    $affectarme->update([
        'inco_affect' => $request->inco_affect,
        'nom_prenomaffect' => $request->nom_prenomaffect,
        'grade_id' => $request->grade_id,
        'service_affect' => $request->service_affect,
        'date_affect' => $request->date_affect,
        'obs_affect' => $request->obs_affect,
        'updated_by' => auth()->id(),
    ]);

    // --- Gestion des relations ---

    // 1. Armes
    // Supprime les anciennes affectations armes liées
    AffectArm::where('affectarme_id', $affectarme->id)->delete();

    if ($request->has('armes')) {
        foreach ($request->armes as $armeId) {
            AffectArm::create([
                'affectarme_id' => $affectarme->id,
                'arme_id' => $armeId,
                'date_affectarms' => now(),
            ]);
        }
    }

    // 2. Munitions
    // Supprime ancienne affectation munition
    AffectMunition::where('affectarme_id', $affectarme->id)->delete();

    if ($request->filled('munition_id') && $request->filled('quant_affectmunition')) {
        $compte = MunitionCompte::where('munition_id', $request->munition_id)
                               ->where('id', $request->munition_compte_id)
                               ->first();

        if (!$compte) {
            return back()->with('error', 'Unité de gestion de munition introuvable.');
        }

        $quantiteTotal = $request->quant_affectmunition * $compte->nombre;

        $munition = Munition::find($request->munition_id);
        if (!$munition || $munition->quant_munition < $quantiteTotal) {
            return back()->with('error', 'Stock de munition insuffisant pour cette affectation.');
        }

        AffectMunition::create([
            'affectarme_id' => $affectarme->id,
            'munition_id' => $request->munition_id,
            'munition_compte_id' => $request->munition_compte_id,
            'quant_affectmunition' => $request->quant_affectmunition,
            'quant_reelmunition' => $quantiteTotal,
            'date_affectmunition' => now(),
        ]);

        // Met à jour le stock (déduit la quantité)
        $munition->quant_munition -= $quantiteTotal;
        $munition->save();
    }

    // 3. Chargeurs
    // Supprime ancienne affectation chargeurs
    AffectChargeur::where('affectarme_id', $affectarme->id)->delete();

    if ($request->has('chargeurs') && $request->filled('quant_affectchargeur')) {
        foreach ($request->chargeurs as $chargeurId) {
            $chargeur = Chargeur::find($chargeurId);

            if (!$chargeur || $chargeur->quant_chargeur < $request->quant_affectchargeur) {
                return back()->with('error', "Quantité insuffisante pour le chargeur ID $chargeurId");
            }

            AffectChargeur::create([
                'affectarme_id' => $affectarme->id,
                'chargeur_id' => $chargeurId,
                'quant_affectchargeur' => $request->quant_affectchargeur,
                'date_affectchargeur' => now(),
            ]);

            $chargeur->quant_chargeur -= $request->quant_affectchargeur;
            $chargeur->save();
        }
    }

    // 4. Matériels spécifiques
    AffectSpecifique::where('affectarme_id', $affectarme->id)->delete();

    if ($request->has('materielspecifiques')) {
        foreach ($request->materielspecifiques as $specifiqueId) {
            AffectSpecifique::create([
                'affectarme_id' => $affectarme->id,
                'materielspecifique_id' => $specifiqueId,
                'date_affectspecifique' => now(),
            ]);
        }
    }

    // 5. Accessoires - Suppression et recréation avec gestion différentielle du stock
    $anciennesAffectAccessoires = AffectAccessoire::where('affectarme_id', $affectarme->id)->get();

    // Restitue le stock des anciennes affectations accessoires
    foreach ($anciennesAffectAccessoires as $ancienne) {
        $accessoire = Accessoire::find($ancienne->accessoire_id);
        if ($accessoire) {
            $accessoire->quantite_access += $ancienne->quant_affectaccessoire;
            $accessoire->save();
        }
    }

    // Supprime les anciennes affectations
    AffectAccessoire::where('affectarme_id', $affectarme->id)->delete();

    // Crée les nouvelles affectations avec décompte du stock
    if ($request->has('accessoires')) {
        foreach ($request->accessoires as $accessoireData) {
            if (isset($accessoireData['id']) && isset($accessoireData['quantite'])) {
                $accessoire = Accessoire::find($accessoireData['id']);

                if ($accessoire && $accessoire->quantite_access >= $accessoireData['quantite']) {
                    AffectAccessoire::create([
                        'affectarme_id' => $affectarme->id,
                        'accessoire_id' => $accessoireData['id'],
                        'quant_affectaccessoire' => $accessoireData['quantite'],
                        'date_affectaccessoire' => now(),
                    ]);

                    $accessoire->quantite_access -= $accessoireData['quantite'];
                    $accessoire->save();
                } else {
                    return back()->with('error', "Stock insuffisant pour l'accessoire {$accessoire->nom_access}");
                }
            }
        }
    }

    // Trace l'activité
    Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Mise à jour d\'une affectation d\'arme',
        'description'=> "L'utilisateur a mis à jour l'affectation {$affectarme->ordre}",
    ]);
    return redirect($request->input('redirect_url', route('utilisateur.affectarmemas.index')))
        ->with('success', 'Affectation mise à jour avec succès.');
}




    /**
     * Remove the specified resource from storage.
        */
    public function destroy(Affectarme $affectarme)
    {
        try {
            // Restituer le stock des accessoires avant suppression
            $affectAccessoires = AffectAccessoire::where('affectarme_id', $affectarme->id)->get();
            foreach ($affectAccessoires as $affectAccessoire) {
                $accessoire = Accessoire::find($affectAccessoire->accessoire_id);
                if ($accessoire) {
                    $accessoire->quantite_access += $affectAccessoire->quant_affectaccessoire;
                    $accessoire->save();
                }
            }

            // Supprimer les relations dépendantes
            AffectArm::where('affectarme_id', $affectarme->id)->delete();
            AffectMunition::where('affectarme_id', $affectarme->id)->delete();
            AffectChargeur::where('affectarme_id', $affectarme->id)->delete();
            AffectSpecifique::where('affectarme_id', $affectarme->id)->delete();
            AffectAccessoire::where('affectarme_id', $affectarme->id)->delete();

            // Supprimer l'affectation principale
            $affectarme->delete();
            // Trace l'activité
            Activity::create([
                'user_id'    => auth()->id(),
                'action'     => 'Suppression d\'une affectation d\'arme',
                'description'=> "L'utilisateur a supprimé l'affectation {$affectarme->ordre}",
            ]);
            return redirect()->back()->with('success', 'Affectation supprimée avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    public function reintegrer(Request $request, $id)
    {
        $affectarme = Affectarme::findOrFail($id);

        // Réintégration Armes
        if ($request->has('armes')) {
            foreach ($request->armes as $armeId) {
                ReintegrerArme::create([
                    'affectarme_id' => $affectarme->id,
                    'arme_id' => $armeId,
                    'date_reintegration' => now(),
                    'observation' => $request->observation,
                    // 'quantite' => 1,
                ]);

                AffectArm::where('affectarme_id', $affectarme->id)
                         ->where('arme_id', $armeId)
                         ->delete();
            }
        }

            // Réintégration Chargeurs
            if ($request->has('chargeurs')) {
                foreach ($request->chargeurs as $chargeurId => $quantite) {
                    if ($quantite > 0) {
                        // 1. Enregistrement dans la table de réintégration
                        ReintegrerChargeur::create([
                            'affectarme_id' => $affectarme->id,
                            'chargeur_id' => $chargeurId,
                            'quantite' => $quantite,
                            'date_reintegration' => now(),
                            'observation' => $request->observation,
                        ]);

                        // 2. Mise à jour de l'affectation
                        $affectation = AffectChargeur::where('affectarme_id', $affectarme->id)
                                                    ->where('chargeur_id', $chargeurId)
                                                    ->first();

                        if ($affectation) {
                            $reste = $affectation->quant_affectchargeur - $quantite;
                            if ($reste > 0) {
                                $affectation->update(['quant_affectchargeur' => $reste]);
                            } else {
                                $affectation->delete();
                            }
                        }

                        // 3. Mise à jour du stock dans la table chargeurs
                        $chargeur = \App\Models\Chargeur::find($chargeurId);
                        if ($chargeur) {
                            $nouvelleQuantite = $chargeur->quant_chargeur + $quantite;
                            $chargeur->update(['quant_chargeur' => $nouvelleQuantite]);
                        }
                    }
                }
            }

                // Réintégration Munitions
            if ($request->has('munition_id') && $request->filled('quant_affectmunition')) {
                $quantite = $request->quant_affectmunition;

                // 1. Enregistrement dans la table de réintégration
                ReintegrerMunition::create([
                    'affectarme_id' => $affectarme->id,
                    'munition_id' => $request->munition_id,
                    'munition_compte_id' => $request->munition_compte_id,
                    'date_reintegration' => now(),
                    'quantite' => $quantite,
                    'observation' => $request->observation,
                ]);

                // 2. Mise à jour de l'affectation
                $affectation = AffectMunition::where('affectarme_id', $affectarme->id)
                                            ->where('munition_id', $request->munition_id)
                                            ->first();

                if ($affectation) {
                    $reste = $affectation->quant_reelmunition - $quantite;
                    if ($reste > 0) {
                        $affectation->update(['quant_reelmunition' => $reste]);
                    } else {
                        $affectation->delete();
                    }
                }

                // 3. Mise à jour du stock dans la table munitions
                $munition = \App\Models\Munition::find($request->munition_id);
                if ($munition) {
                    $nouvelleQuantite = $munition->quant_munition + $quantite;
                    $munition->update(['quant_munition' => $nouvelleQuantite]);
                }
            }

        // Réintégration Matériel spécifique
        if ($request->has('materielspecifiques')) {
            foreach ($request->materielspecifiques as $materielId) {
                ReintegrerSpecifique::create([
                    'affectarme_id' => $affectarme->id,
                    'materielspecifique_id' => $materielId,
                    'date_reintegration' => now(),
                    'observation' => $request->observation,
                ]);

                AffectSpecifique::where('affectarme_id', $affectarme->id)
                                ->where('materielspecifique_id', $materielId)
                                ->delete();
            }
        }

        // Réintégration Accessoires
        if ($request->has('accessoires')) {
            foreach ($request->accessoires as $accessoireId => $quantite) {
                if ($quantite > 0) {
                    // 1. Mise à jour du stock dans la table accessoires
                    $accessoire = Accessoire::find($accessoireId);
                    if ($accessoire) {
                        $accessoire->quantite_access += $quantite;
                        $accessoire->save();
                    }

                    // 2. Mise à jour de l'affectation
                    $affectation = AffectAccessoire::where('affectarme_id', $affectarme->id)
                                                ->where('accessoire_id', $accessoireId)
                                                ->first();

                    if ($affectation) {
                        $reste = $affectation->quant_affectaccessoire - $quantite;
                        if ($reste > 0) {
                            $affectation->update(['quant_affectaccessoire' => $reste]);
                        } else {
                            $affectation->delete();
                        }
                    }
                }
            }
        }
        // Trace l'activité
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Réintégration d\'une affectation d\'arme',
            'description'=> "L'utilisateur a réintégré tout le matériel pour l'affectation {$affectarme->ordre}",
        ]);
        return redirect()->back()->with('success', 'Réintégration effectuée avec succès.')
       ?? redirect()->route('utilisateur.affectarmemas.index');
        // return redirect()->back()->with('success', 'Réintégration effectuée avec succès.');
    }

    public function print($id)
    {
        $affectarme = Affectarme::with([
            'grade',
            'armes',
            'materielspecifiques',
            'chargeurs.calibre',
            'munitions.calibre',
            'accessoires',
        ])->findOrFail($id);
    $initiales = Initiale::first(); // ou ->latest()->first() si tu veux le plus récent
    // Trace l'activité
    Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Impression d\'une affectation',
        'description'=> "L'utilisateur a imprimé l'affectation {$affectarme->ordre}",
    ]);
        return view('utilisateur.affectarmes.print', compact('affectarme', 'initiales'));
    }
}
