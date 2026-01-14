<?php

namespace App\Http\Controllers\utilisateur;

use App\Models\Activity;
use App\Models\Munition;
use Illuminate\Http\Request;
use App\Models\ApprovisionChargeur;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Http\Requests\StoreApprovisionMunitionRequest;
use App\Http\Requests\UpdateApprovisionMunitionRequest;
use App\Models\Chargeur;

class ApprovisionChargeurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $chargeurs = Chargeur::all();
        $approve_chargeur = ApprovisionChargeur::where('created_by', auth()->id())
        ->with(['chargeur'])
        ->orderBy('created_at', 'desc')
        ->get();
        return view('utilisateur.approvissionChargeurs.create', compact('chargeurs', 'approve_chargeur'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'chargeur_id'   => ['required', 'exists:chargeurs,id'],
            'quant_approv' => ['required', 'integer', 'min:1'],
            'date_approv'  => ['required', 'date'],
            'obs_approv'   => ['nullable', 'string'],
        ]);

        // Récupérer la chargeur ciblée
        $chargeur = Chargeur::findOrFail($request->chargeur_id);

        // Enregistrement dans la table approvision_chargeurs
        ApprovisionChargeur::create([
            'chargeur_id'   => $chargeur->id,
            'quant_approv' => $request->quant_approv,
            'date_approv'  => $request->date_approv,
            'obs_approv'   => $request->obs_approv,
            'created_by'    => auth()->id(),
        ]);

        // Mise à jour du stock total
        $chargeur->quant_chargeur += $request->quant_approv;
        $chargeur->updated_by = auth()->id();
        $chargeur->save();

        // Enregistrement de l’activité
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Approvisionnement de chargeur',
            'description'=> "Ajout de {$request->quant_approv} unités à la chargeur ID {$chargeur->id}",
        ]);

        return redirect()->route('utilisateur.chargeurs.approve')
            ->with('success', 'Approvisionnement effectué avec succès.');
    }


    /**
     * Display the specified resource.
     */
    public function show(ApprovisionChargeur $approvisionChargeur)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {

    $approve_chargeur = ApprovisionChargeur::findOrFail($id);
    $chargeurs = Chargeur::all();

    return view('utilisateur.approvissionChargeurs.edit', compact('approve_chargeur', 'chargeurs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quant_approv' => ['required', 'integer', 'min:1'],
            'date_approv' => ['required', 'date'],
            'obs_approv' => ['nullable', 'string'],
        ]);

        $approvision = ApprovisionChargeur::findOrFail($id);
        $chargeur = $approvision->chargeur;

        if (!$chargeur) {
            return redirect()->back()->with('error', 'Chargeur non trouvée.');
        }

        $ancienneQuantite = $approvision->quant_approv;
        $nouvelleQuantite = $request->quant_approv;

        // ⚖️ Calculer la différence
        $diff = $nouvelleQuantite - $ancienneQuantite;

        // 🧮 Mettre à jour le stock dans la table munitions
        $chargeur->quant_chargeur = max(0, $chargeur->quant_chargeur + $diff);
        $chargeur->updated_by = auth()->id();
        $chargeur->save();

        // 🔁 Mettre à jour l’approvisionnement
        $approvision->update([
            'quant_approv' => $nouvelleQuantite,
            'date_approv' => $request->date_approv,
            'obs_approv' => $request->obs_approv,
            'updated_by' => auth()->id(),
        ]);

        // 📋 Enregistrer l’activité
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour approvisionnement',
            'description' => "Modification de l'approvisionnement ID {$approvision->id} : de $ancienneQuantite à $nouvelleQuantite pour la chargeur ID {$chargeur->id}",
        ]);

        return redirect()->route('utilisateur.chargeurs.approve')->with('success', 'Approvisionnement mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    $approve_chargeur = ApprovisionChargeur::findOrFail($id);
    $chargeur = $approve_chargeur->chargeur;

    if ($chargeur && is_numeric($chargeur->quant_chargeur)) {
        $chargeur->quant_chargeur = max(0, $chargeur->quant_chargeur - $approve_chargeur->quant_approv);
        $chargeur->updated_by = auth()->id();
        $chargeur->save();
    }

    $approve_chargeur->delete();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Suppression approvisionnement',
        'description' => "Suppression de l'approvisionnement ID {$approve_chargeur->id} pour la chargeur ID {$chargeur->id}",
    ]);

    return redirect()->route('utilisateur.chargeurs.approve')->with('success', 'Approvisionnement supprimé avec succès.');
}
}
