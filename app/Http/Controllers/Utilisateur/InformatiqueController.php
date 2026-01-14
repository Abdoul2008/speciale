<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Service;
use App\Models\TypeInfo;
use App\Models\Informatique;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreInformatiqueRequest;
use App\Http\Requests\UpdateInformatiqueRequest;
use App\Models\Activity;

class InformatiqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $informatiques = Informatique::all();
        $typeinfos = TypeInfo::all();
        $services = Service::all();
        Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'Materiel Informatique ',
                            'description' => 'L\'utilisateur a consulté la liste des Materiels Informatiques',
                        ]);
        return view('utilisateur.informatiques.index', compact('informatiques','typeinfos', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $typeinfos = TypeInfo::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de materiel informatique',
            'description' => "L'utilisateur est sur la page de creation d\'un materiel informatique",
        ]);
        return view('utilisateur.informatiques.create', compact('typeinfos',  'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreInformatiqueRequest $request)
{
    // Validation des données du formulaire
    $validated = $request->validate([
        'numero_serie'   => ['required', 'string', 'max:255'],
        'designation'  => ['required', 'string', 'max:255'],
        'dateinfo' => ['required', 'date'],
        'etat'             => ['required', 'string', 'max:255'],
        'service_id'       => ['nullable', 'exists:services,id'],
        'tailecran'  => ['nullable', 'integer', 'max:255'],
        'modelecran'  => ['nullable', 'string', 'max:255'],
        'type_info_id'          => ['nullable', 'exists:type_infos,id'],
        'couleur'          => ['nullable', 'string', 'max:255'],
        'provenance'       => ['nullable', 'string', 'max:255'],
        'observation'      => ['nullable', 'string'],
        'photoinfo'            => ['nullable', 'image', 'max:2048'], // max = 2 Mo
    ]);

     // Ajoute l'user_id après validation
    $validated['user_id'] = Auth::id();

    // Gestion de l'upload de la photo si elle est présente
    if ($request->hasFile('photoinfo')) {
        $originalName = $request->file('photoinfo')->getClientOriginalName();
        $photoPath = $request->file('photoinfo')->storeAs('photoinfos', $originalName, 'public');
        $validated['photoinfo'] = $photoPath;  // Ajoute le chemin du fichier dans les données validées
    }

    // Création du véhicule avec les données validées et la photo, si présente
    Informatique::create($validated);
Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Création de matériel informatique',
    'description' => "Matériel créé : N° série = {$validated['numero_serie']}, Désignation = {$validated['designation']}",
]);
    // Redirection avec un message de succès
    return redirect()->route('utilisateur.informatiques.create')->with('success', 'Matériel informatique enregistré avec succès');
}


    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $informatique = Informatique::find($id);
        $typeinfos = TypeInfo::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation de matériel informatique',
            'description' => "Consultation du matériel ID = {$informatique->id}, N° série = {$informatique->numero_serie}",
        ]);
        return view('utilisateur.informatiques.show', compact('informatique', 'typeinfos', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Informatique $informatique)
    {
        $typeinfos = TypeInfo::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de materiel informatique',
            'description' => "L'utilisateur est sur la page de modification d\'un materiel informatique",
        ]);
        return view('utilisateur.informatiques.edit', compact('informatique', 'typeinfos', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateInformatiqueRequest $request, $id)
{
    $informatique = Informatique::findOrFail($id);

    // Vérifie si une nouvelle photo est envoyée
    if ($request->hasFile('photoinfo')) {
        // Supprime l'ancienne photo si elle existe
        if ($informatique->photoinfo && Storage::disk('public')->exists($informatique->photoinfo)) {
            Storage::disk('public')->delete($informatique->photoinfo);
        }

        // Enregistre la nouvelle photo
        $originalName = $request->file('photoinfo')->getClientOriginalName();
        $photoPath = $request->file('photoinfo')->storeAs('photoinfos', $originalName, 'public');

        $informatique->photoinfo = $photoPath; // Mets à jour le champ photo
    }

    // Mets à jour les autres champs
    $informatique->update([
        'numero_serie'   => $request->numero_serie,
        'designation'  => $request->designation,
        'service_id'       => $request->service_id,
        'tailecran'        => $request->tailecran,
        'modelecran'        => $request->modelecran,
        'type_info_id'          => $request->typeinfo_id,
        'couleur'          => $request->couleur,
        'provenance'       => $request->provenance,
        'etat'             => $request->etat,
        'dateinfo' => $request->dateinfo,
        'observation'      => $request->observation,
        'photoinfo'            => $informatique->photoinfo, // Assure que la photo soit aussi mise à jour
        'user_id' => Auth::id(),

    ]);
Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Mise à jour de matériel informatique',
    'description' => "Matériel modifié : ID = {$informatique->id}, N° série = {$informatique->numero_serie}, Désignation = {$informatique->designation}",
]);
    return to_route('utilisateur.informatiques.index')->with('success', 'Materiel informatique mis à jour avec succès');
}

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Informatique $informatique)
    {
        $informatique->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de matériel informatique',
            'description' => "Matériel supprimé : ID = {$informatique->id}, N° série = {$informatique->numero_serie}",
        ]);
        return back()->with('error', 'Materiel informatique supprimer avec succès');
    }

    
}
