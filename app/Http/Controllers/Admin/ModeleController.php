<?php

namespace App\Http\Controllers\Admin;

use App\Models\Modele;
use App\Http\Requests\StoreModeleRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateModeleRequest;
use App\Models\Activity;

class ModeleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $modeles = Modele::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modèle',
            'description' => 'L\'utilisateur est sur la tables modèle de vehicule',
        ]);
        return view('admin.modeles.index', compact('modeles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modèle',
            'description' => 'L’utilisateur est sur la page de creation d\'un modèle de vehicule',
        ]);
        return view('admin.modeles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreModeleRequest $request)
    {
        $data = $request->validated();
    
        // Vérification facultative pour éviter les doublons
        if (Modele::where('nomMod', $data['nomMod'])->exists()) {
            return back()->withErrors(['nomMod' => 'Ce libellé existe déjà.'])->withInput();
        }
    
        Modele::create([
            'nomMod' => $data['nomMod'],
            'obsMod' => $data['obsMod'],
        ]);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modèle',
            'description' => 'L’utilisateur crée un nouveau modèle de vehicule',
        ]);
        return redirect()->route('admin.modeles.index')->with('success', 'Modele créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Modele $modele)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Modele $modele)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modèle',
            'description' => 'L’utilisateur est sur la page de modification d\'un modèle de vehicule',
        ]);
        return view('admin.modeles.edit', compact('modele'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateModeleRequest $request, $id)
    {
        $modele = Modele::findOrFail($id);

    $modele->update([
        'nomMod' => $request->nomMod,
        'obsMod' => $request->obsMod,
    ]);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modèle',
            'description' => 'L’utilisateur modifi le modèle de vehicule',
        ]);
    return redirect()->route('admin.modeles.index')->with('success', 'Modele mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Modele $modele)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modèle',
            'description' => 'L’utilisateur supprime un modèle de vehicule',
        ]);
        $modele->delete();
        return back()->with('error', 'Modele supprimer avec succès?');
    }
}
