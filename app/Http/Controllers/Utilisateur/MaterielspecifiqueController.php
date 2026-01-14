<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Activity;
use App\Models\Materielspecifique;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterielspecifiqueRequest;
use App\Http\Requests\UpdateMaterielspecifiqueRequest;
use App\Models\AffectSpecifique;

class MaterielspecifiqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $specifiqueAffectees = AffectSpecifique::pluck('materielspecifique_id')->toArray(); // Liste des armes déjà affectées
        $materielspecifiques = Materielspecifique::whereNotIn('id', $specifiqueAffectees)->get(); // Armes non affectées
         return view('utilisateur.materielspecifiques.index', compact('materielspecifiques'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('utilisateur.materielspecifiques.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMaterielspecifiqueRequest $request)
    {
         $data = $request->validated();
    
        // Vérification facultative pour éviter les doublons
        if (Materielspecifique::where('nomMat', $data['nomMat'])->exists()) {
            return back()->withErrors(['nomMat' => 'Ce materiel existe déjà.'])->withInput();
        }
    
        Materielspecifique::create([
            'nomMat' => $data['nomMat'],
            'num_serie' => $data['num_serie'],
        ]);
    
        return redirect()->route('utilisateur.materielspecifiques.index')->with('success', 'Materiel specifiques créé avec succès.');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Materielspecifique $materielspecifique)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Materielspecifique $materielspecifique)
    {
        return view('utilisateur.materielspecifiques.edit',compact('materielspecifique'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMaterielspecifiqueRequest $request,$id)
    {
         $materielspecifique = Materielspecifique::findOrFail($id);

         $materielspecifique->update([
        'nomMat' => $request->nomMat,
        'num_serie' => $request->num_serie,
        
    ]);

    return redirect()->route('utilisateur.materielspecifiques.index')->with('success', 'Materiel specifiques mis à jour avec succès.');
   
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Materielspecifique $materielspecifique)
    {
        $materielspecifique->delete();
        return back()->with('error','Materiel specifiques supprimer avec succès');
    }
}
