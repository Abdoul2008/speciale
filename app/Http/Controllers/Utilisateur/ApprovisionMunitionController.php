<?php

namespace App\Http\Controllers\utilisateur;

use App\Models\Activity;
use App\Models\Munition;
use Illuminate\Http\Request;
use App\Models\ApprovisionMunition;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Http\Requests\StoreApprovisionMunitionRequest;
use App\Http\Requests\UpdateApprovisionMunitionRequest;

class ApprovisionMunitionController extends Controller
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
        $munitions = Munition::all();
        $approve_munition = ApprovisionMunition::where('created_by', auth()->id())
        ->with(['munition'])
        ->orderBy('created_at', 'desc')
        ->get();
        return view('utilisateur.approvissionMunitions.create', compact('munitions', 'approve_munition'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'munition_id'   => ['required', 'exists:munitions,id'],
            'quant_approve' => ['required', 'integer', 'min:1'],
            'date_approve'  => ['required', 'date'],
            'obs_approve'   => ['nullable', 'string'],
        ]);

        // Récupérer la munition ciblée
        $munition = Munition::findOrFail($request->munition_id);

        // Enregistrement dans la table approvision_munitions
        ApprovisionMunition::create([
            'munition_id'   => $munition->id,
            'quant_approve' => $request->quant_approve,
            'date_approve'  => $request->date_approve,
            'obs_approve'   => $request->obs_approve,
            'created_by'    => auth()->id(),
        ]);

        // Mise à jour du stock total
        $munition->quant_munition += $request->quant_approve;
        $munition->updated_by = auth()->id();
        $munition->save();

        // Enregistrement de l’activité
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Approvisionnement de munition',
            'description'=> "Ajout de {$request->quant_approve} unités à la munition ID {$munition->id}",
        ]);

        return redirect()->route('utilisateur.munitions.approve')
            ->with('success', 'Approvisionnement effectué avec succès.');
    }


    /**
     * Display the specified resource.
     */
    public function show(ApprovisionMunition $approvisionMunition)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {

    $approve_munition = ApprovisionMunition::findOrFail($id);
    $munitions = Munition::all();

    return view('utilisateur.approvissionMunitions.edit', compact('approve_munition', 'munitions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quant_approve' => ['required', 'integer', 'min:1'],
            'date_approve' => ['required', 'date'],
            'obs_approve' => ['nullable', 'string'],
        ]);

        $approvision = ApprovisionMunition::findOrFail($id);
        $munition = $approvision->munition;

        if (!$munition) {
            return redirect()->back()->with('error', 'Munition non trouvée.');
        }

        $ancienneQuantite = $approvision->quant_approve;
        $nouvelleQuantite = $request->quant_approve;

        // ⚖️ Calculer la différence
        $diff = $nouvelleQuantite - $ancienneQuantite;

        // 🧮 Mettre à jour le stock dans la table munitions
        $munition->quant_munition = max(0, $munition->quant_munition + $diff);
        $munition->updated_by = auth()->id();
        $munition->save();

        // 🔁 Mettre à jour l’approvisionnement
        $approvision->update([
            'quant_approve' => $nouvelleQuantite,
            'date_approve' => $request->date_approve,
            'obs_approve' => $request->obs_approve,
            'updated_by' => auth()->id(),
        ]);

        // 📋 Enregistrer l’activité
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour approvisionnement',
            'description' => "Modification de l'approvisionnement ID {$approvision->id} : de $ancienneQuantite à $nouvelleQuantite pour la munition ID {$munition->id}",
        ]);

        return redirect()->route('utilisateur.munitions.approve')->with('success', 'Approvisionnement mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    $approve_munition = ApprovisionMunition::findOrFail($id);
    $munition = $approve_munition->munition;

    if ($munition && is_numeric($munition->quant_munition)) {
        $munition->quant_munition = max(0, $munition->quant_munition - $approve_munition->quant_approve);
        $munition->updated_by = auth()->id();
        $munition->save();
    }

    $approve_munition->delete();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Suppression approvisionnement',
        'description' => "Suppression de l'approvisionnement ID {$approve_munition->id} pour la munition ID {$munition->id}",
    ]);

    return redirect()->route('utilisateur.munitions.approve')->with('success', 'Approvisionnement supprimé avec succès.');
}
}
