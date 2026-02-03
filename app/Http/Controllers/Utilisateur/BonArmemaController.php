<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Arme;
use App\Models\Grade;
use App\Models\BonArme;
use App\Models\Service;
use App\Models\Activity;
use App\Models\Chargeur;
use App\Models\Initiale;
use App\Models\Munition;
use App\Models\BonArmema;
use App\Models\BonChargeur;
use App\Models\BonMunition;
use Illuminate\Http\Request;
use App\Models\BonSpecifique;
use App\Models\BonAccessoire;
use App\Models\Accessoire;
use App\Models\MunitionCompte;
use App\Models\Materielspecifique;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreBonArmemaRequest;
use App\Http\Requests\UpdateBonArmemaRequest;
use App\Models\User;

class BonArmemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $bonarmemas = BonArmema::with(['grade', 'service'])
                    ->orderByDesc('created_at')
                    ->paginate(10);
                    Activity::create([
                        'user_id' => auth()->id(),
                        'action' => 'Liste d\'un bon',
                        'description' => "L'utilisateur est sur la page de Listing d\'un bon",
                    ]);

    return view('utilisateur.bonArmes.index', compact('bonarmemas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $userId = Auth::id();

        $grades = Grade::all();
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
        $munitions = Munition::all();
        $accessoires = Accessoire::all();
        $services = Service::all();
        $bonarmemas = BonArmema::with(['grade', 'service'])
            ->where('created_by', Auth::id()) // Filtrer par utilisateur connecté
            ->orderByDesc('created_at')
            ->paginate(10);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création d\'un bon',
            'description' => "L'utilisateur est sur la page de creation d\'un bon",
        ]);
        return view('utilisateur.bonArmes.create', compact('grades', 'bonarmemas', 'armes','materielspecifiques','munitions' , 'chargeurs', 'accessoires', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBonArmemaRequest $request)
    {
        // Récupérer le dernier numéro de bon

        $lastNumber = BonArmema::select(DB::raw("MAX(CAST(SUBSTRING(ordre, 5) AS INTEGER)) as max_ordre"))->value('max_ordre');

        $nextNumber = $lastNumber ? $lastNumber + 1 : 1;

        $ordre = 'BON-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        // 1. Création du bon principal
        // dd($request->all());
        $bon = BonArmema::create([
            'ordre'        => $ordre,
            'service_id'   => $request->service_id,
            'nom'          => $request->nom,
            'prenom'       => $request->prenom,
            'inco'         => $request->inco,
            'grade_id'     => $request->grade_id,
            'motif'        => $request->motif,
            'date_bon'     => $request->date_bon,
            'observation'  => $request->observation,
            'created_by'   => Auth::id(),
        ]);

        // 2. Enregistrement des armes si présentes
        if ($request->filled('armes')) {
            foreach ($request->armes as $armeId) {
                BonArme::create([
                    'bon_armema_id' => $bon->id,
                    'arme_id'       => $armeId,
                ]);
            }
        }

        // 3. Enregistrement des matériels spécifiques si présents
        if ($request->filled('materielspecifiques')) {
            // dd($request->materielspecifiques);
            foreach ($request->materielspecifiques as $specifiqueId) {
                BonSpecifique::create([
                    'bon_armema_id'           => $bon->id,
                    'materielspecifique_id'   => $specifiqueId,
                ]);
            }
        }
        // else {
        //     //Test : afficher un message si rien n'est envoyé
        //     dd('Aucune donnée de matériel spécifique reçue');
        //     }



        // 4. Enregistrement des chargeurs si présents
            // Enregistrement des chargeurs
            if ($request->has('chargeurs')) {
                foreach ($request->chargeurs as $chargeurData) {
                    if (!empty($chargeurData['chargeur_id']) && !empty($chargeurData['quant_bonchargeur'])) {
                        $chargeur = Chargeur::find($chargeurData['chargeur_id']);
                        $quantDemandee = $chargeurData['quant_bonchargeur'];

                        if ($chargeur && $chargeur->quant_chargeur >= $quantDemandee) {
                            // Créer le lien bon-chargeur
                            BonChargeur::create([
                                'bon_armema_id'     => $bon->id,
                                'chargeur_id'       => $chargeurData['chargeur_id'],
                                'quant_bonchargeur' => $quantDemandee,
                            ]);

                            // Mise à jour du stock
                            $chargeur->quant_chargeur -= $quantDemandee;
                            $chargeur->save();
                        } else {
                            // Stock insuffisant, tu peux gérer une erreur ici
                            return back()->with('error', "Quantité insuffisante pour le chargeur ID {$chargeurData['chargeur_id']}");
                        }
                    }
                }
            }


            // 5. Vérifie que le tableau 'munitions' est présent
            if ($request->has('munitions')) {
                $munitions = $request->input('munitions');

                foreach ($munitions as $munitionData) {
                    if (
                        !empty($munitionData['munition_id']) &&
                        !empty($munitionData['munition_compte_id']) &&
                        !empty($munitionData['quant_bonmunition']) &&
                        $munitionData['quant_bonmunition'] > 0
                    ) {
                        // Récupérer le compte lié pour obtenir "nombre"
                        $compte = MunitionCompte::find($munitionData['munition_compte_id']);

                        if (!$compte) {
                            return back()->with('error', 'Unité de gestion de munition introuvable.');
                        }

                        $quantReelmunition = $munitionData['quant_bonmunition'] * $compte->nombre;

                        // Récupérer la munition concernée
                        $munition = Munition::find($munitionData['munition_id']);

                        if (!$munition) {
                            return back()->with('error', 'Munition introuvable.');
                        }

                        if ($munition->quant_munition >= $quantReelmunition) {
                            BonMunition::create([
                                'bon_armema_id'      => $bon->id,
                                'munition_id'        => $munitionData['munition_id'],
                                'munition_compte_id' => $munitionData['munition_compte_id'],
                                'quant_bonmunition'  => $munitionData['quant_bonmunition'],
                                'quant_reelmunition' => $quantReelmunition,
                            ]);

                            // Décompte la quantité
                            $munition->quant_munition -= $quantReelmunition;
                            $munition->save();
                        } else {
                            return back()->with('error', 'Stock de munition insuffisant pour cette affectation.');
                        }
                    }
                }
            }

        // 6. Enregistrement des accessoires si présents
        if ($request->has('accessoires')) {
            foreach ($request->accessoires as $accessoireData) {
                if (!empty($accessoireData['accessoire_id']) && !empty($accessoireData['quant_bonaccessoire'])) {
                    $accessoire = Accessoire::find($accessoireData['accessoire_id']);
                    $quantDemandee = $accessoireData['quant_bonaccessoire'];

                    if ($accessoire && $accessoire->quantite_access >= $quantDemandee) {
                        // Créer le lien bon-accessoire
                        BonAccessoire::create([
                            'bon_armema_id'        => $bon->id,
                            'accessoire_id'        => $accessoireData['accessoire_id'],
                            'quant_bonaccessoire'  => $quantDemandee,
                        ]);

                        // Mise à jour du stock
                        $accessoire->quantite_access -= $quantDemandee;
                        $accessoire->save();
                    } else {
                        return back()->with('error', "Quantité insuffisante pour l'accessoire ID {$accessoireData['accessoire_id']}");
                    }
                }
            }
        }

            Activity::create([
                'user_id'    => auth()->id(),
                'action'     => 'Création d\'un bon',
                'description'=> "L'utilisateur a créé le bon {$bon->ordre}",
            ]);
        return redirect()->route('utilisateur.bonarmements.create')->with('success', 'Bon enregistré avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
            $bonarmema = BonArmema::with([
                'bonArmes.arme',
                'bonChargeurs.chargeur.calibre',
                'bonMunitions.munition.calibre',
                'bonSpecifiques.materielSpecifique',
                'bonAccessoires.accessoire'
            ])
        ->findOrFail($id);

    Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Consultation d\'un bon',
        'description'=> "L'utilisateur a consulté le bon {$bonarmema->ordre}",
    ]);
    return view('utilisateur.bonArmes.show', compact('bonarmema'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $bon = BonArmema::with([
            'service',
            'grade',
            'armes',
            'materielspecifiques',
            'chargeurs',
            'munitions',
            'munitions.munitionComptes'
        ])->findOrFail($id);

        $services = Service::all();
        $grades = Grade::all();
        // $armes = Arme::all();
        // 1️⃣ Armes déjà liées à ce bon (à garder dans la liste)
        $armesDuBon = BonArme::where('bon_armema_id', $bon->id) // adapte le nom de la colonne
            ->pluck('arme_id')
            ->toArray();

        // 2️⃣ Sélectionner toutes les armes disponibles
        $armes = Arme::whereNotIn('id', function ($query) {
                $query->select('arme_id')
                    ->from('bon_arme')
                    ->where('is_active', true);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('arme_id')
                    ->from('affect_arms');
            })
            // 3️⃣ Réinclure les armes de ce bon
            ->orWhereIn('id', $armesDuBon)
            ->get();
        // $materielspecifiques = MaterielSpecifique::all();
        // 1️⃣ Les matériels déjà liés à ce bon (pour les réafficher dans le formulaire)
        $specifiquesDuBon = BonSpecifique::where('bon_armema_id', $bon->id) // adapte "bon_id" si le champ s'appelle autrement
            ->pluck('materielspecifique_id')
            ->toArray();

        // 2️⃣ Matériels disponibles
        $materielspecifiques = MaterielSpecifique::whereNotIn('id', function ($query) {
                $query->select('materielspecifique_id')
                    ->from('bon_specifique')
                    ->where('is_active', true);
            })
            ->whereNotIn('id', function ($query) {
                $query->select('materielspecifique_id')
                    ->from('affect_specifiques');
            })
            // 3️⃣ Réinclure ceux du bon en cours
            ->orWhereIn('id', $specifiquesDuBon)
            ->get();
        $chargeurs = Chargeur::with('calibre')->get();
        $munitions = Munition::with('calibre', 'munitionComptes')->get();
        $accessoires = Accessoire::all();
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Ouverture modification bon',
            'description'=> "L'utilisateur a ouvert le formulaire de modification pour le bon {$bon->ordre}",
        ]);
        return view('utilisateur.bonArmes.edit', compact(
            'bon',
            'services',
            'grades',
            'armes',
            'materielspecifiques',
            'chargeurs',
            'munitions',
            'accessoires'
        ));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBonArmemaRequest $request, BonArmema $bon)
    {

         DB::transaction(function () use ($request, $bon) {
    // 1. Mise à jour des champs principaux du bon
    $bon->update([
        'service_id'   => $request->service_id,
        'nom'          => $request->nom,
        'prenom'       => $request->prenom,
        'inco'         => $request->inco,
        'grade_id'     => $request->grade_id,
        'motif'        => $request->motif,
        'date_bon'     => $request->date_bon,
        'observation'  => $request->observation,
        'updated_by'   => Auth::id(),
    ]);

    // 2. Mise à jour des armes liées : suppression puis ajout
    // Récupérer les armes envoyées dans la requête
    $armesEnvoyees = $request->input('armes', []);

    // Récupérer les armes existantes liées au bon
    $armesExistantes = BonArme::where('bon_armema_id', $bon->id)->pluck('arme_id')->toArray();

    // Calculer les armes à ajouter (ce qui n'existe pas déjà)
    $armesAAjouter = array_diff($armesEnvoyees, $armesExistantes);

    // Calculer les armes à supprimer (qui existent mais ne sont plus dans la requête)
    $armesASupprimer = array_diff($armesExistantes, $armesEnvoyees);

    // Ajouter les nouvelles armes
    foreach ($armesAAjouter as $armeId) {
        BonArme::create([
            'bon_armema_id' => $bon->id,
            'arme_id'       => $armeId,
        ]);
    }

    // Supprimer les armes retirées
    if (!empty($armesASupprimer)) {
        BonArme::where('bon_armema_id', $bon->id)
            ->whereIn('arme_id', $armesASupprimer)
            ->delete();
    }

    // 3. Mise à jour des matériels spécifiques : suppression puis ajout
    // Récupérer les matériels spécifiques envoyés dans la requête
    $materielsEnvoyes = $request->input('materielspecifiques', []);

    // Récupérer les matériels existants liés au bon
    $materielsExistants = BonSpecifique::where('bon_armema_id', $bon->id)->pluck('materielspecifique_id')->toArray();

    // Calculer les matériels à ajouter
    $materielsAAjouter = array_diff($materielsEnvoyes, $materielsExistants);

    // Calculer les matériels à supprimer
    $materielsASupprimer = array_diff($materielsExistants, $materielsEnvoyes);

    // Ajouter les nouveaux matériels
    foreach ($materielsAAjouter as $matId) {
        BonSpecifique::create([
            'bon_armema_id'         => $bon->id,
            'materielspecifique_id' => $matId,
        ]);
    }

    // Supprimer les matériels retirés
    if (!empty($materielsASupprimer)) {
        BonSpecifique::where('bon_armema_id', $bon->id)
                    ->whereIn('materielspecifique_id', $materielsASupprimer)
                    ->delete();
    }


    // 4. Mise à jour des chargeurs : ajout et Supprimer les chargeurs qui ne sont plus envoyés
    // Chargeurs
    $chargeursData = $request->input('chargeurs', []);
    $existingChargeurs = BonChargeur::where('bon_armema_id', $bon->id)->get()->keyBy('chargeur_id');
    $chargeurIdsEnvoyes = [];

    foreach ($chargeursData as $chargeurData) {
        if (empty($chargeurData['chargeur_id']) || empty($chargeurData['quant_bonchargeur'])) {
            continue;
        }

        $chargeurId = $chargeurData['chargeur_id'];
        $nouvelleQuantite = (int)$chargeurData['quant_bonchargeur'];
        $chargeurIdsEnvoyes[] = $chargeurId;

        $chargeur = Chargeur::find($chargeurId); // stock réel

        if ($existingChargeurs->has($chargeurId)) {
            // Mise à jour
            $bonChargeur = $existingChargeurs->get($chargeurId);
            $ancienneQuantite = $bonChargeur->quant_bonchargeur;

            if ($ancienneQuantite != $nouvelleQuantite) {
                $diff = $nouvelleQuantite - $ancienneQuantite; // différence (peut être positive ou négative)

                // Vérifier stock pour ajout (diff > 0)
                if ($diff > 0 && $chargeur->quant_chargeur < $diff) {
                    return back()->with('error', "Stock insuffisant pour le chargeur ID $chargeurId");
                }

                // Mise à jour du bon
                $bonChargeur->quant_bonchargeur = $nouvelleQuantite;
                $bonChargeur->save();

                // Mise à jour du stock réel
                $chargeur->quant_chargeur -= $diff; // soustrait si diff>0, ajoute si diff<0
                $chargeur->save();
            }
        } else {
            // Nouveau bonChargeur
            if ($chargeur->quant_chargeur < $nouvelleQuantite) {
                return back()->with('error', "Stock insuffisant pour le chargeur ID $chargeurId");
            }

            BonChargeur::create([
                'bon_armema_id'     => $bon->id,
                'chargeur_id'       => $chargeurId,
                'quant_bonchargeur' => $nouvelleQuantite,
            ]);

            // Mise à jour stock réel
            $chargeur->quant_chargeur -= $nouvelleQuantite;
            $chargeur->save();
        }
    }

    // Supprimer les chargeurs retirés
    $chargeursSupprimes = $existingChargeurs->keys()->diff($chargeurIdsEnvoyes);

    foreach ($chargeursSupprimes as $chargeurIdSupprime) {
        $bonChargeur = $existingChargeurs->get($chargeurIdSupprime);
        $chargeur = Chargeur::find($chargeurIdSupprime);

        if ($chargeur) {
            // Remet à jour le stock en rajoutant la quantité supprimée
            $chargeur->quant_chargeur += $bonChargeur->quant_bonchargeur;
            $chargeur->save();
        }

        // Supprimer le bonChargeur
        $bonChargeur->delete();
    }


    // Munitions
    $munitionsData = $request->input('munitions', []);
    $existingMunitions = BonMunition::where('bon_armema_id', $bon->id)->get()->keyBy('munition_id');
    $munitionIdsEnvoyes = [];

    foreach ($munitionsData as $munition) {
        if (
            empty($munition['munition_id']) ||
            empty($munition['munition_compte_id']) ||
            empty($munition['quant_bonmunition']) ||
            $munition['quant_bonmunition'] <= 0
        ) {
            continue;
        }

        $munitionId = $munition['munition_id'];
        $munitionIdsEnvoyes[] = $munitionId;

        $compte = MunitionCompte::find($munition['munition_compte_id']);
        if (!$compte) {
            continue; // ou gérer l'erreur
        }

        $nouvelleQuantiteBon = (int)$munition['quant_bonmunition'];
        $quantReelmunition = $nouvelleQuantiteBon * $compte->nombre;

        $munitionStock = Munition::find($munitionId);

        if ($existingMunitions->has($munitionId)) {
            $bonMunition = $existingMunitions->get($munitionId);

            $ancienneQuantiteBon = $bonMunition->quant_bonmunition;
            $ancienneQuantiteReelle = $bonMunition->quant_reelmunition;

            if (
                $bonMunition->munition_compte_id != $munition['munition_compte_id'] ||
                $ancienneQuantiteBon != $nouvelleQuantiteBon ||
                $ancienneQuantiteReelle != $quantReelmunition
            ) {
                $diffReel = $quantReelmunition - $ancienneQuantiteReelle; // différence à appliquer au stock

                if ($diffReel > 0 && $munitionStock->quant_munition < $diffReel) {
                    return back()->with('error', "Stock insuffisant pour la munition ID $munitionId");
                }

                $bonMunition->munition_compte_id = $munition['munition_compte_id'];
                $bonMunition->quant_bonmunition = $nouvelleQuantiteBon;
                $bonMunition->quant_reelmunition = $quantReelmunition;
                $bonMunition->save();

                $munitionStock->quant_munition -= $diffReel;
                $munitionStock->save();
            }
        } else {
            if ($munitionStock->quant_munition < $quantReelmunition) {
                return back()->with('error', "Stock insuffisant pour la munition ID $munitionId");
            }

            BonMunition::create([
                'bon_armema_id'      => $bon->id,
                'munition_id'        => $munitionId,
                'munition_compte_id' => $munition['munition_compte_id'],
                'quant_bonmunition'  => $nouvelleQuantiteBon,
                'quant_reelmunition' => $quantReelmunition,
            ]);

            $munitionStock->quant_munition -= $quantReelmunition;
            $munitionStock->save();
        }
    }

    // Supprimer les munitions retirées
    $munitionsSupprimees = $existingMunitions->keys()->diff($munitionIdsEnvoyes);

    foreach ($munitionsSupprimees as $munitionIdSupprime) {
        $bonMunition = $existingMunitions->get($munitionIdSupprime);
        $munitionStock = Munition::find($munitionIdSupprime);

        if ($munitionStock) {
            $munitionStock->quant_munition += $bonMunition->quant_reelmunition;
            $munitionStock->save();
        }

        $bonMunition->delete();
    }


    // 5. Mise à jour des accessoires
    $accessoiresData = $request->input('accessoires', []);
    $existingAccessoires = BonAccessoire::where('bon_armema_id', $bon->id)->get()->keyBy('accessoire_id');
    $accessoireIdsEnvoyes = [];

    foreach ($accessoiresData as $accessoireData) {
        if (empty($accessoireData['accessoire_id']) || empty($accessoireData['quant_bonaccessoire'])) {
            continue;
        }

        $accessoireId = $accessoireData['accessoire_id'];
        $nouvelleQuantite = (int)$accessoireData['quant_bonaccessoire'];
        $accessoireIdsEnvoyes[] = $accessoireId;

        $accessoire = Accessoire::find($accessoireId);

        if ($existingAccessoires->has($accessoireId)) {
            // Mise à jour
            $bonAccessoire = $existingAccessoires->get($accessoireId);
            $ancienneQuantite = $bonAccessoire->quant_bonaccessoire;

            if ($ancienneQuantite != $nouvelleQuantite) {
                $diff = $nouvelleQuantite - $ancienneQuantite;

                if ($diff > 0 && $accessoire->quantite_access < $diff) {
                    return back()->with('error', "Stock insuffisant pour l'accessoire ID $accessoireId");
                }

                $bonAccessoire->quant_bonaccessoire = $nouvelleQuantite;
                $bonAccessoire->save();

                $accessoire->quantite_access -= $diff;
                $accessoire->save();
            }
        } else {
            // Nouveau bonAccessoire
            if ($accessoire->quantite_access < $nouvelleQuantite) {
                return back()->with('error', "Stock insuffisant pour l'accessoire ID $accessoireId");
            }

            BonAccessoire::create([
                'bon_armema_id'        => $bon->id,
                'accessoire_id'        => $accessoireId,
                'quant_bonaccessoire'  => $nouvelleQuantite,
            ]);

            $accessoire->quantite_access -= $nouvelleQuantite;
            $accessoire->save();
        }
    }

    // Supprimer les accessoires retirés
    $accessoiresSupprimes = $existingAccessoires->keys()->diff($accessoireIdsEnvoyes);

    foreach ($accessoiresSupprimes as $accessoireIdSupprime) {
        $bonAccessoire = $existingAccessoires->get($accessoireIdSupprime);
        $accessoire = Accessoire::find($accessoireIdSupprime);

        if ($accessoire) {
            $accessoire->quantite_access += $bonAccessoire->quant_bonaccessoire;
            $accessoire->save();
        }

        $bonAccessoire->delete();
    }


    });

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Mise à jour d\'un bon',
            'description'=> "L'utilisateur a mis à jour le bon {$bon->ordre}",
        ]);

    return redirect($request->input('redirect_url', route('utilisateur.bonarmements.index')))
                     ->with('success', 'Bon mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $bon = BonArmema::findOrFail($id);

            // 1. Remettre à jour la quantité des chargeurs
            foreach ($bon->bonChargeurs as $bonChargeur) {
                $chargeur = $bonChargeur->chargeur;
                if ($chargeur) {
                    // On ajoute la quantité utilisée dans le bon au stock actuel
                    $chargeur->quant_chargeur += $bonChargeur->quant_bonchargeur;
                    $chargeur->save();
                }
            }

            // 2. Remettre à jour la quantité des munitions
            foreach ($bon->bonMunitions as $bonMunition) {
                $munition = $bonMunition->munition;
                if ($munition) {
                    // On ajoute la quantité réelle utilisée dans le bon au stock actuel
                    $munition->quant_munition += $bonMunition->quant_reelmunition;
                    $munition->save();
                }
            }

            // 3. Remettre à jour la quantité des accessoires
            foreach ($bon->bonAccessoires as $bonAccessoire) {
                $accessoire = $bonAccessoire->accessoire;
                if ($accessoire) {
                    $accessoire->quantite_access += $bonAccessoire->quant_bonaccessoire;
                    $accessoire->save();
                }
            }

            // Supprimer les relations associées
            $bon->bonChargeurs()->delete();
            $bon->bonMunitions()->delete();
            $bon->bonAccessoires()->delete();

            // Supprimer le bon
            $bon->delete();

            DB::commit();

            return redirect()->route('utilisateur.bonarmements.index')
                            ->with('success', 'Bon supprimé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            Activity::create([
                'user_id'    => auth()->id(),
                'action'     => 'Suppression d\'un bon',
                'description'=> "L'utilisateur a supprimé le bon {$bon->ordre}",
            ]);
            return redirect()->route('utilisateur.bonarmements.index')
                            ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }


        public function printBon($id)
    {
        $bon = BonArmema::with([
            'grade',
            'service',
            'armes',
            'user',
            'materielspecifiques',
            'chargeurs.calibre',
            'munitions.calibre',
        ])->findOrFail($id);
    $initiales = Initiale::first(); // ou ->latest()->first() si tu veux le plus récent
    // Log de l'impression
    Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Impression d\'un bon',
        'description'=> "L'utilisateur a imprimé le bon {$bon->ordre}",
    ]);
        return view('utilisateur.bonArmes.print', compact('bon','initiales'));
    }

public function reintegrer(Request $request, BonArmema $bon)
{
    // Vérifier si le bon est actif avant de réintégrer le matériel
    if ($bon->isActive()) { // Utiliser la méthode isActive() pour vérifier l'état
        // Démarrer une transaction pour assurer la cohérence des mises à jour
        DB::beginTransaction();
        try {
            // Désactiver le matériel (is_active = false)
            $bon->bonArmes()->update(['is_active' => false]);
            $bon->bonSpecifiques()->update(['is_active' => false]);
            $bon->bonChargeurs()->update(['is_active' => false]);
            $bon->bonAccessoires()->update(['is_active' => false]);
            $bon->bonMunitions()->update(['is_active' => false]);

            // (Optionnel) Ajouter une colonne 'etat' si tu veux mettre "bon" ou autre ici
            // $bon->bonArmes()->update(['etat' => 'bon']); etc.

            // Enregistrer l'activité
            Activity::create([
                'user_id'    => auth()->id(),
                'action'     => 'Réintégration de matériel',
                'description'=> "L'utilisateur a réintégré tout le matériel du bon {$bon->ordre}",
            ]);

            // Valider les modifications
            DB::commit();

            return redirect()->back()->with('success', 'Matériel réintégré avec succès.');
        } catch (\Exception $e) {
            // Annuler la transaction en cas d'erreur
            DB::rollBack();

            return redirect()->back()->with('error', 'Erreur lors de la réintégration du matériel : ' . $e->getMessage());
        }
    } else {
        return redirect()->back()->with('error', 'Le bon n\'est pas actif.');
    }
}

}
