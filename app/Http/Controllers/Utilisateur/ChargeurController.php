<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Calibre;
use App\Models\Service;
use App\Models\Activity;
use App\Models\Chargeur;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreChargeurRequest;
use App\Http\Requests\UpdateChargeurRequest;

class ChargeurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chargeurs = Chargeur::all();
        $calibres = Calibre::all();
        $services = Service::all();
        Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'Chargeurs d\'arme ',
                            'description' => 'L\'utilisateur a consulté la liste des chargeurs',
                        ]);
        return view('utilisateur.chargeurs.index', compact('calibres','chargeurs', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $chargeurs = Chargeur::where('created_by', auth()->id())
        ->with(['calibre'])
        ->orderBy('created_at', 'desc')
        ->get();
        $calibres = Calibre::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de chargeur',
            'description' => "L'utilisateur est sur la page de creation d\'un chargeur",
        ]);
        return view('utilisateur.chargeurs.create', compact('calibres', 'services', 'chargeurs'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreChargeurRequest $request)
{
    // Validation des données du formulaire
    $validated = $request->validate([
        'materiau'   => ['nullable', 'string'],
        'capacite'  => ['required', 'integer', 'max:255'],
        'quant_chargeur'  => ['required', 'integer'],
        'etat'  => ['required', 'string'],
        'date_aqui'  => 'required|date',
        'calibre_id'             => ['nullable', 'exists:calibres,id'],
        'service_id'       => ['nullable', 'exists:services,id'],
        'observe_chargeur'      => ['nullable', 'string'],
        'autre'       => ['nullable', 'string', 'max:255'],

    ]);
        // Ajoute l'utilisateur connecté
        $validated['created_by'] = auth()->id();
    // Création du véhicule avec les données validées et la photo, si présente
    Chargeur::create($validated);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de chargeur',
            'description' => "L'utilisateur a enregistré le chargeur : {$validated['capacite']} {$validated['date_aqui']}",
        ]);
    // Redirection avec un message de succès
    return redirect()->route('utilisateur.chargeurs.create')->with('success', 'chargeurs enregistré avec succès');
}


    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $chargeur = Chargeur::find($id);
        $calibres = Calibre::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation de chargeur',
            'description' => "L'utilisateur a consulté le chargeur ID : {$chargeur->id}",
        ]);
        return view('utilisateur.chargeurs.show', compact('chargeur','calibres',  'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chargeur $chargeur)
    {
        $calibres = Calibre::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de chargeur',
            'description' => "L'utilisateur est sur la page de modification d\'un chargeur",
        ]);
        return view('utilisateur.chargeurs.edit', compact( 'calibres', 'chargeur', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateChargeurRequest $request, $id)
{
    $chargeur = Chargeur::findOrFail($id);


    // Mets à jour les autres champs
    $chargeur->update([
        'materiau'   => $request->materiau,
        'capacite'  => $request->capacite,
        'service_id'       => $request->service_id,
        'quant_chargeur'        => $request->quant_chargeur,
        'calibre_id'        => $request->calibre_id,
        'etat'          => $request->etat,
        'date_aqui'       => $request->date_aqui,
        'observe_chargeur' => $request->observe_chargeur,
        'autre'      => $request->autre,
    ]);

            $validated = $request->validated();
            $validated['updated_by'] = auth()->id();
            $chargeur->update($validated);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de chargeur',
            'description' => "L'utilisateur a modifié le chargeur ID : {$chargeur->id} - Nom : {$request->capacite} {$request->date_aqui}",
        ]);
    return to_route('utilisateur.chargeurs.index')->with('success', 'Chargeur mis à jour avec succès');
}

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chargeur $chargeur)
    {
        $chargeur->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de chargeur',
            'description' => "L'utilisateur a supprimé le chargeur ID : {$chargeur->id} - Nom : {$chargeur->capacite} {$chargeur->date_aqui}",
        ]);
        return back()->with('error', 'Chargeur supprimer avec succès');
    }

}
