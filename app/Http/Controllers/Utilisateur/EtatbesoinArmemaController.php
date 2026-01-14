<?php

namespace App\Http\Controllers\utilisateur;

use App\Models\Activity;
use Illuminate\Http\Request;
use App\Models\EtatbesoinArmema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Initiale;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEtatbesoinArmemaRequest;
use App\Http\Requests\UpdateEtatbesoinArmemaRequest;

class EtatbesoinArmemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {

    $groupedBesoinsarmemas = EtatbesoinArmema::with('users')
                          ->where('user_id', auth()->id())
                          ->orderBy('created_at', 'desc')
                          ->get()
                          ->groupBy('libelle_etatarme');
                          Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'État de besoins Armément',
                            'description' => 'L\'utilisateur a consulté la liste des états de besoins Armément',
                        ]);
    return view('utilisateur.besoinarmemas.index', compact( 'groupedBesoinsarmemas'));

    }

    /**
     * Show the form for creating a new resource.
     */
        public function create()
        {
            $userId = auth()->id(); // ID de l'utilisateur connecté

            $besoinarmes = EtatbesoinArmema::with('users')
                ->where('user_id', $userId) // filtre selon le créateur
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy('libelle_etatarme');
                Activity::create([
                    'user_id' => auth()->id(),
                    'action' => 'État de besoins Armément',
                    'description' => 'L\'utilisateur a accédé au formulaire de création d\'état de besoins Armément',
                ]);
            return view('utilisateur.besoinarmemas.create', [
                'groupedBesoinsarmemas' => $besoinarmes
            ]);
        }

    /**
     * Store a newly created resource in storage.
     */
    
public function store(Request $request)
{
    $request->validate([
        'libelle_etatarme' => 'required|string',
        'designationarmes' => 'required|array|min:1',
        'designationarmes.*.designationarme' => 'required|string|max:255',
        'designationarmes.*.quantitearme' => 'required|numeric|min:1',
        'designationarmes.*.prix_unitarme' => 'required|numeric|min:0',
    ]);

    try {
        DB::beginTransaction();

        // 1. Générer le numéro séquentiel pour ce groupe
        $lastGroup = EtatbesoinArmema::latest('created_at')->first();
        $groupNumber = $lastGroup ? intval(substr($lastGroup->numero_groupearme, -3)) + 1 : 1;
        $numeroGroupe = 'EB-' . now()->format('Y') . '-' . str_pad($groupNumber, 3, '0', STR_PAD_LEFT);

        // 2. Créer l'identifiant de groupe
        $libelleEtatId = Str::uuid();

        foreach ($request->designationarmes as $item) {
            EtatbesoinArmema::create([
                'numero_groupearme' => $numeroGroupe, // Format: EB-2024-001
                'libelle_etatarme' => $request->libelle_etatarme,
                'libelle_etatarme_id' => $libelleEtatId,
                'designationarme' => $item['designationarme'],
                'quantitearme' => $item['quantitearme'],
                'prix_unitarme' => $item['prix_unitarme'],
                'prix_totalarme' => round($item['quantitearme'] * $item['prix_unitarme'], 2),
                'etatarme' => 'en attente',
                'user_id' => auth()->id(),
                'created_at' => now(),
            ]);
        }

        DB::commit();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins Armément',
            'description' => 'L\'utilisateur a créé un état de besoins Armément: ' . $numeroGroupe,
        ]);

        // Enregistrer l'ID dans la session
        session()->flash('libelle_etatarme_id', $libelleEtatId);

        return redirect()->back()
            ->with([
                'success' => 'État de besoins Armément enregistré avec succès',
                'numero_groupearme' => $numeroGroupe,
                'print_ready' => true
            ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
               ->with('error', 'Erreur lors de l\'enregistrement: '.$e->getMessage())
               ->withInput();
    }
}

    /**
     * Display the specified resource.
     */
 public function show($libelle_etatarme_id)
{
    $besoinarmes = EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etatarme_id)
                ->orderBy('created_at')
                ->get();
                
    if ($besoinarmes->isEmpty()) {
        abort(404);
    }

    // Récupérer les initiales si nécessaire
    $initiales = Initiale::first(); // Adaptez selon votre logique
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins Armément',
            'description' => 'L\'utilisateur a consulté le détail de l\'état de besoins Armément ID : ' . $libelle_etatarme_id,
        ]);
    return view('utilisateur.besoinarmemas.show', compact('besoinarmes', 'initiales'));
}

    /**
     * Show the form for editing the specified resource.
     */
public function edit($libelle_etatarme_id)
{
    try {
        // 1. Vérifier que l'utilisateur est authentifié
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter');
        }

        // 2. Récupérer le groupe de besoins avec vérifications
        $besoinarmes = EtatbesoinArmema::with('users')
                       ->where('libelle_etatarme_id', $libelle_etatarme_id)
                       ->orderBy('created_at', 'desc')
                       ->get();

        // 3. Vérifications supplémentaires
        if ($besoinarmes->isEmpty()) {
            return redirect()->back()->with('error', 'Aucun besoin trouvé pour ce groupe');
        }

        if ($besoinarmes->first()->user_id != auth()->id()) {
            return redirect()->back()->with('error', 'Vous ne pouvez modifier que vos propres demandes');
        }

        // 4. Préparer les données pour la vue
        $data = [
            'groupedBesoinsarmemas' => $besoinarmes->groupBy('libelle_etatarme'),
            'libelle_etatarme' => $besoinarmes->first()->libelle_etatarme,
            'libelle_etatarme_id' => $libelle_etatarme_id,
            'etat' => $besoinarmes->first()->etat,
            'user_name' => $besoinarmes->first()->users->name . ' ' . $besoinarmes->first()->users->prename,
            'created_at' => $besoinarmes->first()->created_at->format('d/m/Y'),
            'total_items' => $besoinarmes->count(),
            'total_amount' => $besoinarmes->sum('prix_totalarme')
        ];
            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins Armément',
                'description' => 'L\'utilisateur a ouvert l\'édition de l\'état de besoins ID : ' . $libelle_etatarme_id,
            ]);
        // 5. Charger la vue d'édition
        return view('utilisateur.besoinarmemas.edit', $data);

    } catch (\Exception $e) {
        return redirect()->route('utilisateur.besoinarmemas.index')
               ->with('error', 'Erreur lors de la récupération: ' . $e->getMessage());
    }
}

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $libelle_etatarme_id)
{
    // Validation des données
    $validated = $request->validate([
        'libelle_etatarme' => 'required|string|max:255',
        'designationarmes' => 'required|array|min:1',
        'designationarmes.*.id' => 'sometimes|nullable|exists:etatbesoin_armemas,id,libelle_etatarme_id,'.$libelle_etatarme_id,
        'designationarmes.*.designationarme' => 'required|string|max:255',
        'designationarmes.*.quantitearme' => 'required|numeric|min:1',
        'designationarmes.*.prix_unitarme' => 'required|numeric|min:0',
        'deleted_items' => 'sometimes|array',
        'deleted_items.*' => 'exists:etatbesoin_armemas,id,libelle_etatarme_id,'.$libelle_etatarme_id,
    ]);

    try {
        DB::beginTransaction();

        // 1. Récupérer le numéro de groupe existant
        $existingGroup = EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etatarme_id)->first();
        $numeroGroupe = $existingGroup ? $existingGroup->numero_groupearme : null;

        // 2. Supprimer les lignes marquées pour suppression
        if ($request->has('deleted_items')) {
            EtatbesoinArmema::whereIn('id', $request->deleted_items)->delete();
        }

        // 3. Mettre à jour le libellé pour tous les besoins du groupe (sans toucher au numéro)
        EtatbesoinArmema::where('libelle_etat_id', $libelle_etatarme_id)
              ->update(['libelle_etatarme' => $validated['libelle_etatarme']]);

        // 4. Traiter chaque désignation
        foreach ($validated['designationarmes'] as $item) {
            $data = [
                'designationarme' => $item['designationarme'],
                'quantitearme' => $item['quantitearme'],
                'prix_unitarme' => $item['prix_unitarme'],
                'prix_totalarme' => $item['quantitearme'] * $item['prix_unitarme'],
                'user_id' => auth()->id(),
            ];

            if (!empty($item['id'])) {
                // Mise à jour de la ligne existante
                EtatbesoinArmema::where('id', $item['id'])->update($data);
            } else {
                // Création d'une nouvelle ligne avec le même numéro de groupe
                EtatbesoinArmema::create(array_merge($data, [
                    'libelle_etatarme' => $validated['libelle_etatarme'],
                    'libelle_etatarme_id' => $libelle_etatarme_id,
                    'numero_groupearme' => $numeroGroupe, // Conserve le numéro original
                    'etat' => 'en attente'
                ]));
            }
        }

        DB::commit();
            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins Armément',
                'description' => 'L\'utilisateur a mis à jour l\'état de besoins Armément ID : ' . $libelle_etatarme_id,
            ]);
        return redirect()->route('utilisateur.besoinarmemas.index')
               ->with('success', 'L\'état de besoins Armément a été mis à jour avec succès.');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
               ->with('error', 'Erreur lors de la mise à jour: '.$e->getMessage())
               ->withInput();
    }
}
        public function valider($libelle_etatarme_id)
        {
            try {
                DB::beginTransaction();

                // Met à jour tous les besoins du groupe
                EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etatarme_id)
                    ->update(['etat' => 'validé']);

                DB::commit();
                Activity::create([
                    'user_id' => auth()->id(),
                    'action' => 'État de besoins Armément',
                    'description' => 'L\'utilisateur a validé l\'état de besoins Armément ID : ' . $libelle_etatarme_id,
                ]);
                return redirect()->back()->with('success', 'État de besoins Armément validé avec succès.');
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
            }
        }

    /**
     * Remove the specified resource from storage.
     */
        public function destroy($libelle_etatarme_id)
        {
            try {
                DB::beginTransaction();

                // Supprimer tous les besoins associés à ce libelle_etat_id
                EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etatarme_id)->delete();

                DB::commit();
                    Activity::create([
                        'user_id' => auth()->id(),
                        'action' => 'État de besoins Armément',
                        'description' => 'L\'utilisateur a supprimé le groupe d\'états de besoins Armément ID : ' . $libelle_etatarme_id,
                    ]);
                return redirect()->route('utilisateur.besoinarmemas.index')
                    ->with('success', 'Le groupe de besoins a été supprimé avec succès.');

            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()
                    ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
            }
        }

    // Dans BesoinController.php
public function print($libelle_etatarme_id)
{
    $besoinarmes = EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etatarme_id)->get();

    // On peut récupérer le libellé s'il est lié par une relation ou un champ direct
    $libellearme = optional($besoinarmes->first())->libelle_etatarme ?? 'Inconnu';
    $initiales = Initiale::first(); // ou ->latest()->first() si tu veux le plus récent
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins Armément',
            'description' => 'L\'utilisateur a généré l\'impression de l\'état de besoins Armément ID : ' . $libelle_etatarme_id,
        ]);
    return view('utilisateur.besoinarmemas.print', compact('besoinarmes', 'libellearme', 'initiales'));
}
public function imprimer($libelle_etatarme_id)
{
    $besoinarmes = EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etatarme_id)->get();

    // On peut récupérer le libellé s'il est lié par une relation ou un champ direct
    $libellearme = optional($besoinarmes->first())->libelle_etatarme ?? 'Inconnu';
    $initiales = Initiale::first(); // ou ->latest()->first() si tu veux le plus récent
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins Armément',
            'description' => 'L\'utilisateur a généré l\'impression de l\'état de besoins Armément ID : ' . $libelle_etatarme_id,
        ]);
    return view('utilisateur.besoinarmemas.imprimer', compact('besoinarmes', 'libellearme', 'initiales'));
}
}
