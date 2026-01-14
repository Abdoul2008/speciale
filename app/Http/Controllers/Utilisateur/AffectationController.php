<?php

namespace App\Http\Controllers\Utilisateur;


use App\Models\Affectation;
use App\Models\Service;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAffectationRequest;
use App\Http\Requests\UpdateAffectationRequest;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehicule;

class AffectationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicules = Vehicule::all();
        $affectations = Affectation::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a consulté la liste des affectations',
        ]);
        return view('utilisateur.affectations.index', compact('vehicules','affectations', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userId = Auth::id(); // récupère l'ID de l'utilisateur connecté
    $affectations = Affectation::where('user_id', $userId)->with(['services', 'vehicules.marques'])->get();
        // $vehicules = Vehicule::where('is_affecte', false)->get();
                $vehicules = Vehicule::where('is_affecte', false)
            ->whereDoesntHave('affectationActive')
            ->where(function ($query) {
                $query->whereDoesntHave('bons')
                    ->orWhereHas('bons', function ($q) {
                        $q->where('etat_bon', 'reintegrer');
                    });
            })
            ->get();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a ouvert le formulaire de création d\'une affectation',
        ]);
        return view('utilisateur.affectations.create', compact('vehicules', 'services','affectations'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreAffectationRequest $request)
{
    // Récupérer les données validées
    $validated = $request->validated();

    // Récupérer le véhicule concerné
    $vehicule = Vehicule::find($validated['vehicule_id']);

    // Vérifie s'il est déjà en cours d'affectation
    if ($vehicule->affectationActive) {
        return redirect()->back()->with('error', 'Ce véhicule est déjà affecté.');
    }

    // Création de l'affectation avec is_active = true
    Affectation::create([
        'vehicule_id'      => $validated['vehicule_id'],
        'service_id'       => $validated['service_id'],
        'date_affect'      => $validated['date_affect'],
        'observe_affect'   => $validated['observe_affect'],
        'is_active'        => true,
        'user_id'          => Auth::id(), // <- ID de l'utilisateur connecté
    ]);

    // Marquer le véhicule comme affecté (facultatif si tu veux doubler le contrôle)
    $vehicule->update(['is_affecte' => true]);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a enregistré une nouvelle affectation (Véhicule ID : ' . $validated['vehicule_id'] . ')',
        ]);
    return redirect()->route('utilisateur.affectations.create')
        ->with('success', 'Affectation enregistrée avec succès.');
}




    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $affectation = Affectation::find($id);
        $vehicules = Vehicule::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a consulté les détails de l\'affectation ID : ' . $id,
        ]);
        return view('utilisateur.affectations.show', compact('vehicules', 'affectation', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Affectation $affectation)
    {
        $vehicules = Vehicule::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a ouvert le formulaire d\'édition de l\'affectation ID : ' . $affectation->id,
        ]);
        return view('utilisateur.affectations.edit', compact('vehicules',  'affectation', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateAffectationRequest $request, $id)
{
    $affectation = Affectation::findOrFail($id);

   

    // Mets à jour les autres champs
    $affectation->update([
        'date_affect' => $request->date_affect,
        'service_id'       => $request->service_id,
        'vehicule_id'        => $request->vehicule_id,
        'observe_affect' => $request->observe_affect,
        'autre'      => $request->autre,
        'user_id'          => Auth::id(), // <- ID de l'utilisateur connecté
    ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a modifié l\'affectation ID : ' . $affectation->id,
        ]);
    return to_route('utilisateur.affectations.index')->with('success', 'Affectation mis à jour avec succès');
}

    

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Affectation $affectation)
{
    // Met à jour le statut du véhicule comme non affecté
    $vehicule = $affectation->vehicules;
    if ($vehicule) {
        $vehicule->is_affecte = false;
        $vehicule->save();
    }

    // Supprime l'affectation
    $affectation->delete();
    Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Affectation',
    'description' => 'L\'utilisateur a supprimé l\'affectation ID : ' . $affectation->id,
    ]);
    return back()->with('success', 'Affectation supprimée avec succès.');
}


public function reintegration($id)
{
    $affectation = Affectation::findOrFail($id);

    $affectation->is_active = false;
    $affectation->date_reint = now(); // Ajoute la date du jour
    $affectation->save();
    Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Affectation',
    'description' => 'L\'utilisateur a réintégré le véhicule affecté (Affectation ID : ' . $affectation->id . ')',
]);
    return redirect()->back()->with('success', 'Véhicule réintégré avec succès.');
}


}
