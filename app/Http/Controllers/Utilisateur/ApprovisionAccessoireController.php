<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Accessoire;
use App\Models\ApprovisionAccessoire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Activity;

class ApprovisionAccessoireController extends Controller
{
    /**
     * Show the form for creating a new approvision.
     */
    public function create()
    {
        $accessoires = Accessoire::all();
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Approvisionnement d\'accessoire',
            'description'=> "L'utilisateur est sur la page d'approvisionnement d'un accessoire",
        ]);
        return view('utilisateur.accessoires.approve', compact('accessoires'));
    }

    /**
     * Store a newly created approvision in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'accessoire_id'  => 'required|exists:accessoires,id',
            'date_approve'   => 'required|date',
            'quant_approve'  => 'required|integer|min:1',
            'obs_approve'    => 'nullable|string',
        ]);

        $validated['created_by'] = Auth::id();

        $approvision = ApprovisionAccessoire::create($validated);

        // Augmenter la quantité de l'accessoire
        $accessoire = Accessoire::find($validated['accessoire_id']);
        $accessoire->increment('quantite_access', $validated['quant_approve']);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Approvisionnement d\'accessoire',
            'description'=> "L'utilisateur a approvisionné: {$accessoire->nom_access} avec {$validated['quant_approve']} unités",
        ]);

        return redirect()->route('utilisateur.accessoires.approve')
                        ->with('success', 'Accessoire approvisionné avec succès!');
    }

    /**
     * Remove the specified approvision from storage.
     */
    public function destroy(ApprovisionAccessoire $approvisionAccessoire)
    {
        $accessoire = $approvisionAccessoire->accessoire;
        $quantite = $approvisionAccessoire->quant_approve;

        // Diminuer la quantité de l'accessoire
        $accessoire->decrement('quantite_access', $quantite);

        $approvisionAccessoire->delete();

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Suppression d\'approvisionnement',
            'description'=> "L'utilisateur a supprimé un approvisionnement: {$accessoire->nom_access}",
        ]);

        return redirect()->route('utilisateur.accessoires.approve')
                        ->with('success', 'Approvisionnement supprimé avec succès!');
    }

    /**
     * Show the form for editing an approvision.
     */
    public function edit(ApprovisionAccessoire $approvisionAccessoire)
    {
        $accessoires = Accessoire::all();
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Édition d\'approvisionnement',
            'description'=> "L'utilisateur est en train d'éditer un approvisionnement",
        ]);
        return view('utilisateur.accessoires.approve_edit', compact('approvisionAccessoire', 'accessoires'));
    }

    /**
     * Update the specified approvision in storage.
     */
    public function update(Request $request, ApprovisionAccessoire $approvisionAccessoire)
    {
        $validated = $request->validate([
            'accessoire_id'  => 'required|exists:accessoires,id',
            'date_approve'   => 'required|date',
            'quant_approve'  => 'required|integer|min:1',
            'obs_approve'    => 'nullable|string',
        ]);

        // Récupérer l'ancienne quantité pour ajuster
        $ancienneQuantite = $approvisionAccessoire->quant_approve;
        $nouvelleQuantite = $validated['quant_approve'];
        $difference = $nouvelleQuantite - $ancienneQuantite;

        // Mettre à jour l'accessoire original si changement
        if ($approvisionAccessoire->accessoire_id != $validated['accessoire_id']) {
            $ancienAccessoire = $approvisionAccessoire->accessoire;
            $ancienAccessoire->decrement('quantite_access', $ancienneQuantite);

            $nouvelAccessoire = Accessoire::find($validated['accessoire_id']);
            $nouvelAccessoire->increment('quantite_access', $nouvelleQuantite);
        } else {
            // Même accessoire, ajuster la différence
            $accessoire = $approvisionAccessoire->accessoire;
            if ($difference > 0) {
                $accessoire->increment('quantite_access', $difference);
            } else {
                $accessoire->decrement('quantite_access', abs($difference));
            }
        }

        $approvisionAccessoire->update($validated);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Modification d\'approvisionnement',
            'description'=> "L'utilisateur a modifié un approvisionnement",
        ]);

        return redirect()->route('utilisateur.accessoires.approve')
                        ->with('success', 'Approvisionnement modifié avec succès!');
    }
}
