<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\BesoinTransmission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Initiale;
use App\Models\User;

class BesoinTransmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groupedBesoins = BesoinTransmission::with('users')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('libelle_etat');

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins Transmission',
            'description' => 'L\'utilisateur a consulté la liste des états de besoins transmission',
        ]);

        return view('utilisateur.besoin_transmissions.index', compact('groupedBesoins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userId = auth()->id();

        $besoins = BesoinTransmission::with('users')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('libelle_etat');

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins Transmission',
            'description' => 'L\'utilisateur a accédé au formulaire de création d\'état de besoins transmission',
        ]);

        return view('utilisateur.besoin_transmissions.create', [
            'groupedBesoins' => $besoins
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'libelle_etat' => 'required|string',
            'designations' => 'required|array|min:1',
            'designations.*.designation' => 'required|string|max:255',
            'designations.*.quantite' => 'required|numeric|min:1',
            'designations.*.prix_unit' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // 1. Générer le numéro séquentiel pour ce groupe
            $lastGroup = BesoinTransmission::latest('created_at')->first();
            $groupNumber = $lastGroup ? intval(substr($lastGroup->numero_groupe, -3)) + 1 : 1;
            $numeroGroupe = 'EBT-' . now()->format('Y') . '-' . str_pad($groupNumber, 3, '0', STR_PAD_LEFT);

            // 2. Créer l'identifiant de groupe
            $libelleEtatId = Str::uuid();

            foreach ($request->designations as $item) {
                BesoinTransmission::create([
                    'numero_groupe' => $numeroGroupe,
                    'libelle_etat' => $request->libelle_etat,
                    'libelle_etat_id' => $libelleEtatId,
                    'designation' => $item['designation'],
                    'quantite' => $item['quantite'],
                    'prix_unit' => $item['prix_unit'],
                    'prix_total' => round($item['quantite'] * $item['prix_unit'], 2),
                    'statut' => 'en_attente',
                    'user_id' => auth()->id(),
                    'created_at' => now(),
                ]);
            }

            DB::commit();
            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins Transmission',
                'description' => 'L\'utilisateur a créé un état de besoins transmission : ' . $numeroGroupe,
            ]);

            // Enregistrer l'ID dans la session
            session()->flash('libelle_etat_id', $libelleEtatId);

            return redirect()->back()
                ->with([
                    'success' => 'État de besoins transmission enregistré avec succès',
                    'numero_groupe' => $numeroGroupe,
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
    public function show($libelle_etat_id)
    {
        $besoins = BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)
            ->orderBy('created_at')
            ->get();

        if ($besoins->isEmpty()) {
            abort(404);
        }

        $initiales = Initiale::first();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins Transmission',
            'description' => 'L\'utilisateur a consulté le détail de l\'état de besoins transmission ID : ' . $libelle_etat_id,
        ]);

        return view('utilisateur.besoin_transmissions.show', compact('besoins', 'initiales'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($libelle_etat_id)
    {
        try {
            if (!auth()->check()) {
                return redirect()->route('login')->with('error', 'Veuillez vous connecter');
            }

            $besoins = BesoinTransmission::with('users')
                ->where('libelle_etat_id', $libelle_etat_id)
                ->orderBy('created_at', 'desc')
                ->get();

            if ($besoins->isEmpty()) {
                return redirect()->back()->with('error', 'Aucun besoin trouvé pour ce groupe');
            }

            if ($besoins->first()->user_id != auth()->id()) {
                return redirect()->back()->with('error', 'Vous ne pouvez modifier que vos propres demandes');
            }

            $data = [
                'groupedBesoins' => $besoins->groupBy('libelle_etat'),
                'libelle_etat' => $besoins->first()->libelle_etat,
                'libelle_etat_id' => $libelle_etat_id,
                'user_name' => $besoins->first()->users->name . ' ' . $besoins->first()->users->prename,
                'created_at' => $besoins->first()->created_at->format('d/m/Y'),
                'total_items' => $besoins->count(),
                'total_amount' => $besoins->sum('prix_total')
            ];

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins Transmission',
                'description' => 'L\'utilisateur a ouvert l\'édition de l\'état de besoins transmission ID : ' . $libelle_etat_id,
            ]);

            return view('utilisateur.besoin_transmissions.edit', $data);

        } catch (\Exception $e) {
            return redirect()->route('utilisateur.besoins-transmissions.index')
                ->with('error', 'Erreur lors de la récupération: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $libelle_etat_id)
    {
        $validated = $request->validate([
            'libelle_etat' => 'required|string|max:255',
            'designations' => 'required|array|min:1',
            'designations.*.id' => 'sometimes|nullable|exists:besoin_transmissions,id,libelle_etat_id,'.$libelle_etat_id,
            'designations.*.designation' => 'required|string|max:255',
            'designations.*.quantite' => 'required|numeric|min:1',
            'designations.*.prix_unit' => 'required|numeric|min:0',
            'deleted_items' => 'sometimes|array',
            'deleted_items.*' => 'exists:besoin_transmissions,id,libelle_etat_id,'.$libelle_etat_id,
        ]);

        try {
            DB::beginTransaction();

            $existingGroup = BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)->first();
            $numeroGroupe = $existingGroup ? $existingGroup->numero_groupe : null;

            if ($request->has('deleted_items')) {
                BesoinTransmission::whereIn('id', $request->deleted_items)->delete();
            }

            BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)
                ->update(['libelle_etat' => $validated['libelle_etat']]);

            foreach ($validated['designations'] as $item) {
                $data = [
                    'designation' => $item['designation'],
                    'quantite' => $item['quantite'],
                    'prix_unit' => $item['prix_unit'],
                    'prix_total' => $item['quantite'] * $item['prix_unit'],
                    'user_id' => auth()->id(),
                ];

                if (!empty($item['id'])) {
                    BesoinTransmission::where('id', $item['id'])->update($data);
                } else {
                    BesoinTransmission::create(array_merge($data, [
                        'libelle_etat' => $validated['libelle_etat'],
                        'libelle_etat_id' => $libelle_etat_id,
                        'numero_groupe' => $numeroGroupe,
                        'statut' => 'en_attente'
                    ]));
                }
            }

            DB::commit();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins Transmission',
                'description' => 'L\'utilisateur a mis à jour l\'état de besoins transmission ID : ' . $libelle_etat_id,
            ]);

            return redirect()->route('utilisateur.besoins-transmissions.index')
                ->with('success', 'L\'état de besoins transmission a été mis à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la mise à jour: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Valider un état de besoin
     */
    public function valider($libelle_etat_id)
    {
        try {
            DB::beginTransaction();

            BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)
                ->update(['statut' => 'valide']);

            DB::commit();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins Transmission',
                'description' => 'L\'utilisateur a validé l\'état de besoins transmission ID : ' . $libelle_etat_id,
            ]);

            return redirect()->back()->with('success', 'État de besoins transmission validé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    /**
     * Update status of a besoin group
     */
    public function updateStatut(Request $request, $libelle_etat_id)
    {
        $validated = $request->validate([
            'statut' => 'required|in:en_attente,en_cours,valide,rejete'
        ]);

        try {
            DB::beginTransaction();

            BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)
                ->update(['statut' => $validated['statut']]);

            DB::commit();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins Transmission',
                'description' => 'Changement de statut à ' . $validated['statut'] . ' pour le groupe ID : ' . $libelle_etat_id,
            ]);

            return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    /**
     * Reject a besoin group with a motif
     */
    public function rejeter(Request $request, $libelle_etat_id)
    {
        $validated = $request->validate([
            'motif_rejet' => 'required|string|min:10|max:200'
        ], [
            'motif_rejet.required' => 'Le motif de rejet est obligatoire.',
            'motif_rejet.min' => 'Le motif doit contenir au moins 10 caractères.',
            'motif_rejet.max' => 'Le motif ne peut pas dépasser 200 caractères.'
        ]);

        try {
            DB::beginTransaction();

            BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)
                ->update([
                    'statut' => 'rejete',
                    'motif_rejet' => $validated['motif_rejet']
                ]);

            DB::commit();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins Transmission',
                'description' => 'Rejet de l\'état de besoins transmission ID : ' . $libelle_etat_id,
            ]);

            return redirect()->back()->with('success', 'État de besoins transmission rejeté avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($libelle_etat_id)
    {
        try {
            DB::beginTransaction();

            BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)->delete();

            DB::commit();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins Transmission',
                'description' => 'L\'utilisateur a supprimé le groupe d\'états de besoins transmission ID : ' . $libelle_etat_id,
            ]);

            return redirect()->route('utilisateur.besoins-transmissions.index')
                ->with('success', 'Le groupe de besoins transmission a été supprimé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Print view for a besoin group
     */
    public function print($libelle_etat_id)
    {
        $besoins = BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)->get();
        $libelle = optional($besoins->first())->libelle_etat ?? 'Inconnu';
        $initiales = Initiale::first();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins Transmission',
            'description' => 'L\'utilisateur a généré l\'impression de l\'état de besoins transmission ID : ' . $libelle_etat_id,
        ]);

        return view('utilisateur.besoin_transmissions.print', compact('besoins', 'libelle', 'initiales'));
    }

    /**
     * Imprimer view for a besoin group
     */
    public function imprimer($libelle_etat_id)
    {
        $besoins = BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)->get();
        $libelle = optional($besoins->first())->libelle_etat ?? 'Inconnu';
        $initiales = Initiale::first();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins Transmission',
            'description' => 'L\'utilisateur a généré l\'impression de l\'état de besoins transmission ID : ' . $libelle_etat_id,
        ]);

        return view('utilisateur.besoin_transmissions.imprimer', compact('besoins', 'libelle', 'initiales'));
    }
}
