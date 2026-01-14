<?php

namespace App\Http\Controllers\Admin;


use App\Models\Initiale;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInitialeRequest;
use App\Http\Requests\UpdateInitialeRequest;

class InitialeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $initiales = Initiale::all();
        return view('admin.initiales.index', compact('initiales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.initiales.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreInitialeRequest $request)
{
    // Validation des données du formulaire
    $validated = $request->validate([
        'nom_cdt'   => ['required', 'string', 'max:255'],
        'nom_buro'  => ['required', 'string', 'max:255'],
        'devise' => ['required', 'string'],
        'minist1' => ['required', 'string'],
        'minist2' => ['required', 'string'],
        'corps' => ['required', 'string'],
        'legion' => ['required', 'string'],
        'pays' => ['required', 'string'],
        'decoration' => ['required', 'string'],
        'ville' => ['required', 'string'],
        'autre'       => ['nullable', 'string', 'max:255'],

    ]);

    // Création du véhicule avec les données validées et la photo, si présente
    Initiale::create($validated);

    // Redirection avec un message de succès
    return redirect()->route('admin.initiales.create')->with('success', 'Initiales enregistré avec succès');
}


    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $initiale = Initiale::find($id);
        return view('admin.initiales.show', compact( 'initiale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Initiale $initiale)
    {
        return view('admin.initiales.edit', compact(  'initiale'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateInitialeRequest $request, $id)
{
    $initiale = Initiale::findOrFail($id);

   

    // Mets à jour les autres champs
    $initiale->update([
        'nom_cdt'   => $request->nom_cdt,
        'nom_buro'  => $request->nom_buro,
        'devise'          => $request->devise,
        'minist1' => $request->minist1,
        'minist2'             => $request->minist2,
        'corps'             => $request->corps,
        'legion'             => $request->legion,
        'pays'             => $request->pays,
        'decoration'             => $request->decoration,
        'ville'             => $request->ville,
        'autre'      => $request->autre,

    ]);


    return to_route('admin.initiales.index')->with('success', 'Initiale mis à jour avec succès');
}

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Initiale $initiale)
    {
        $initiale->delete();
        return back()->with('error', 'Initiale supprimer avec succès');
    }

    
}
