<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Accessoire;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Activity;

class AccessoireController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Accessoire::query();

        // Filtrer par recherche
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nom_access', 'ilike', '%' . $search . '%')
                  ->orWhere('type_access', 'ilike', '%' . $search . '%');
            });
        }

        $accessoires = $query->get();
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Listing des accessoires',
            'description'=> "L'utilisateur a consulté la liste des accessoires",
        ]);
        return view('utilisateur.accessoires.index', compact('accessoires'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Création d\'accessoire',
            'description'=> "L'utilisateur est sur la page de création d'un accessoire",
        ]);
        return view('utilisateur.accessoires.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_access'        => 'required|string|max:255',
            'quantite_access'   => 'required|integer|min:0',
            'type_access'       => 'nullable|string|max:255',
            'observation_access' => 'nullable|string',
        ]);

        $accessoire = Accessoire::create($validated);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Création d\'accessoire',
            'description'=> "L'utilisateur a créé un accessoire: {$accessoire->nom_access}",
        ]);

        return redirect()->route('utilisateur.accessoires.create')
                        ->with('success', 'Accessoire créé avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Accessoire $accessoire)
    {
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Consultation d\'accessoire',
            'description'=> "L'utilisateur a consulté l'accessoire: {$accessoire->nom_access}",
        ]);
        return view('utilisateur.accessoires.show', compact('accessoire'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Accessoire $accessoire)
    {
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Édition d\'accessoire',
            'description'=> "L'utilisateur est en train d'éditer l'accessoire: {$accessoire->nom_access}",
        ]);
        return view('utilisateur.accessoires.edit', compact('accessoire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Accessoire $accessoire)
    {
        $validated = $request->validate([
            'nom_access'        => 'required|string|max:255',
            'quantite_access'   => 'required|integer|min:0',
            'type_access'       => 'nullable|string|max:255',
            'observation_access' => 'nullable|string',
        ]);

        $accessoire->update($validated);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Modification d\'accessoire',
            'description'=> "L'utilisateur a modifié l'accessoire: {$accessoire->nom_access}",
        ]);

        return redirect()->route('utilisateur.accessoires.index')
                        ->with('success', 'Accessoire modifié avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Accessoire $accessoire)
    {
        $nom = $accessoire->nom_access;
        $accessoire->delete();

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Suppression d\'accessoire',
            'description'=> "L'utilisateur a supprimé l'accessoire: {$nom}",
        ]);

        return redirect()->route('utilisateur.accessoires.index')
                        ->with('success', 'Accessoire supprimé avec succès!');
    }
}
