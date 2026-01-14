<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Type;
use App\Models\Marque;
use App\Models\Modele;
use App\Models\Service;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\StoreVehiculeRequest;
use App\Http\Requests\UpdateVehiculeRequest;
use App\Models\Activity;

class VehiculeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicules = Vehicule::where('is_affecte', false)
    ->whereDoesntHave('affectationActive')
    ->where(function ($query) {
        $query->whereDoesntHave('bons')
              ->orWhereHas('bons', function ($q) {
                  $q->where('etat_bon', 'reintegrer');
              });
    })
    ->get();
        $types = Type::all();
        $modeles = Modele::all();
        $marques = Marque::all();
        $services = Service::all();
        Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'Liste vehicules ',
                            'description' => 'L\'utilisateur a consulté la liste des vehicules',
                        ]);
        return view('utilisateur.vehicules.index', compact('vehicules','types','modeles', 'marques', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = Type::all();
        $modeles = Modele::all();
        $marques = Marque::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de vehicule',
            'description' => "L'utilisateur est sur la page de creation d\'un vehicule",
        ]);
        return view('utilisateur.vehicules.create', compact('types','modeles', 'marques', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreVehiculeRequest $request)
{
    // Validation des données du formulaire
    $validated = $request->validate([
        'numero_chassis'   => ['required', 'string', 'max:255'],
        'immatriculation'  => ['nullable', 'string', 'max:255'],
        'date_manufacture' => ['required', 'date'],
        'etat'             => ['required', 'string', 'max:255'],
        'service_id'       => ['nullable', 'exists:services,id'],
        'modele_id'        => ['nullable', 'exists:modeles,id'],
        'marque_id'        => ['nullable', 'exists:marques,id'],
        'type_id'          => ['nullable', 'exists:types,id'],
        'couleur'          => ['nullable', 'string', 'max:255'],
        'provenance'       => ['nullable', 'string', 'max:255'],
        'observation'      => ['nullable', 'string'],
        'photo'            => ['nullable', 'image', 'max:2048'], // max = 2 Mo
    ]);

    // Gestion de l'upload de la photo si elle est présente
    if ($request->hasFile('photo')) {
        $originalName = $request->file('photo')->getClientOriginalName();
        $photoPath = $request->file('photo')->storeAs('photos', $originalName, 'public');
        $validated['photo'] = $photoPath;  // Ajoute le chemin du fichier dans les données validées
    }

    // Création du véhicule avec les données validées et la photo, si présente
    Vehicule::create($validated);
Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Création de véhicule',
    'description' => "L'utilisateur a enregistré un véhicule : Châssis = {$validated['numero_chassis']}, Immatriculation = {$validated['immatriculation']}",
]);
    // Redirection avec un message de succès
    return redirect()->route('utilisateur.vehicules.create')->with('success', 'Véhicule enregistré avec succès');
}


    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $vehicule = Vehicule::find($id);
        $types = Type::all();
        $modeles = Modele::all();
        $marques = Marque::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation de véhicule',
            'description' => "L'utilisateur a consulté le véhicule ID : {$vehicule->id}",
        ]);
        return view('utilisateur.vehicules.show', compact('vehicule', 'types','modeles', 'marques', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicule $vehicule)
    {
        $types = Type::all();
        $modeles = Modele::all();
        $marques = Marque::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de vehicule',
            'description' => "L'utilisateur est sur la page de modification d\'un vehicule",
        ]);
        return view('utilisateur.vehicules.edit', compact('vehicule', 'types','modeles', 'marques', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateVehiculeRequest $request, $id)
{
    $vehicule = Vehicule::findOrFail($id);

    // Vérifie si une nouvelle photo est envoyée
    if ($request->hasFile('photo')) {
        // Supprime l'ancienne photo si elle existe
        if ($vehicule->photo && Storage::disk('public')->exists($vehicule->photo)) {
            Storage::disk('public')->delete($vehicule->photo);
        }

        // Enregistre la nouvelle photo
        $originalName = $request->file('photo')->getClientOriginalName();
        $photoPath = $request->file('photo')->storeAs('photos', $originalName, 'public');

        $vehicule->photo = $photoPath; // Mets à jour le champ photo
    }

    // Mets à jour les autres champs
    $vehicule->update([
        'numero_chassis'   => $request->numero_chassis,
        'immatriculation'  => $request->immatriculation,
        'service_id'       => $request->service_id,
        'marque_id'        => $request->marque_id,
        'modele_id'        => $request->modele_id,
        'type_id'          => $request->type_id,
        'couleur'          => $request->couleur,
        'provenance'       => $request->provenance,
        'etat'             => $request->etat,
        'date_manufacture' => $request->date_manufacture,
        'observation'      => $request->observation,
        'photo'            => $vehicule->photo, // Assure que la photo soit aussi mise à jour
    ]);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de véhicule',
            'description' => "L'utilisateur a modifié le véhicule ID : {$vehicule->id} (Immatriculation : {$vehicule->immatriculation})",
        ]);
    return to_route('utilisateur.vehicules.index')->with('success', 'Véhicule mis à jour avec succès');
}

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicule $vehicule)
    {
        $vehicule->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de véhicule',
            'description' => "L'utilisateur a supprimé le véhicule ID : {$vehicule->id} (Immatriculation : {$vehicule->immatriculation})",
        ]);
        return back()->with('error', 'Vehicule supprimer avec succès');
    }

    
}
