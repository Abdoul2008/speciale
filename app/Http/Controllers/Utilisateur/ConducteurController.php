<?php

namespace App\Http\Controllers\Utilisateur;


use App\Models\Service;
use App\Models\Conducteur;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Vehicule;
use App\Http\Requests\StoreConducteurRequest;
use App\Http\Requests\UpdateConducteurRequest;
use App\Models\Activity;
use App\Models\Grade;
use App\Models\Permi;

class ConducteurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $grades = Grade::all();
        $permis = Permi::all();
        $conducteurs = Conducteur::all();
        $services = Service::all();
        Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'Conducteur de vehicules ',
                            'description' => 'L\'utilisateur a consulté la liste des conducteurs de vehicules',
                        ]);
        return view('utilisateur.conducteurs.index', compact('grades','permis','conducteurs', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $grades = Grade::all();
        $permis = Permi::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de conducteur',
            'description' => "L'utilisateur est sur la page de creation d\'un conducteur",
        ]);
        return view('utilisateur.conducteurs.create', compact('grades','permis', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreConducteurRequest $request)
{
    // Validation des données du formulaire
    $validated = $request->validate([
        'inco_conduc'   => ['required', 'string', 'max:255'],
        'nom_conduc'  => ['required', 'string', 'max:255'],
        'prenom_conduc' => ['required', 'string'],
        'grade_id'             => ['nullable', 'exists:grades,id'],
        'service_id'       => ['nullable', 'exists:services,id'],
        'permi_id'        => ['nullable', 'exists:permis,id'],
        'observe_conduc'      => ['nullable', 'string'],
        'autre'       => ['nullable', 'string', 'max:255'],

    ]);

    // Création du véhicule avec les données validées et la photo, si présente
    Conducteur::create($validated);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de conducteur',
            'description' => "L'utilisateur a enregistré le conducteur : {$validated['nom_conduc']} {$validated['prenom_conduc']}",
        ]);
    // Redirection avec un message de succès
    return redirect()->route('utilisateur.conducteurs.create')->with('success', 'conducteurs enregistré avec succès');
}


    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $conducteur = Conducteur::find($id);
        $grades = Grade::all();
        $services = Service::all();
        $permis = Permi::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation de conducteur',
            'description' => "L'utilisateur a consulté le conducteur ID : {$conducteur->id}",
        ]);
        return view('utilisateur.conducteurs.show', compact('permis','grades', 'conducteur', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conducteur $conducteur)
    {
        $grades = Grade::all();
        $services = Service::all();
        $permis = Permi::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de conducteur',
            'description' => "L'utilisateur est sur la page de modification d\'un conducteur",
        ]);
        return view('utilisateur.conducteurs.edit', compact('grades', 'permis', 'conducteur', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateConducteurRequest $request, $id)
{
    $conducteur = Conducteur::findOrFail($id);

   

    // Mets à jour les autres champs
    $conducteur->update([
        'inco_conduc'   => $request->inco_conduc,
        'nom_conduc'  => $request->nom_conduc,
        'service_id'       => $request->service_id,
        'grade_id'        => $request->grade_id,
        'prenom_conduc'          => $request->prenom_conduc,
        'permi_id'       => $request->permi_id,
        'observe_conduc' => $request->observe_conduc,
        'autre'      => $request->autre,
        'autre2'             => $request->autre2,
    ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de conducteur',
            'description' => "L'utilisateur a modifié le conducteur ID : {$conducteur->id} - Nom : {$request->nom_conduc} {$request->prenom_conduc}",
        ]);
    return to_route('utilisateur.conducteurs.index')->with('success', 'conducteur mis à jour avec succès');
}

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conducteur $conducteur)
    {
        $conducteur->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de conducteur',
            'description' => "L'utilisateur a supprimé le conducteur ID : {$conducteur->id} - Nom : {$conducteur->nom_conduc} {$conducteur->prenom_conduc}",
        ]);
        return back()->with('error', 'conducteur supprimer avec succès');
    }

    
}
