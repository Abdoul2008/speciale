<?php

namespace App\Http\Controllers\Admin;

use App\Models\CallibreCat;
use App\Models\CategorieMunition;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class CallibreCatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, CategorieMunition $categorieMunition)
    {
        $query = CallibreCat::where('categorie_munition_id', $categorieMunition->id);

        // Filtrer par recherche
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $query->where('calibre_cat', 'ilike', '%' . $search . '%');
        }

        $callibres = $query->latest()->paginate(10);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Calibres Catégorie Munition',
            'description'=> "L'utilisateur a consulté les calibres de la catégorie: {$categorieMunition->nom_cat_munition}",
        ]);

        return view('admin.callibres_cat.index', compact('callibres', 'categorieMunition'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(CategorieMunition $categorieMunition)
    {
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Création calibre catégorie',
            'description'=> "L'utilisateur est sur la page de création d'un calibre pour: {$categorieMunition->nom_cat_munition}",
        ]);

        return view('admin.callibres_cat.create', compact('categorieMunition'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, CategorieMunition $categorieMunition)
    {
        $validated = $request->validate([
            'calibre_cat'  => 'required|string|max:255',
            'obs_cat'      => 'nullable|string',
        ]);

        $validated['categorie_munition_id'] = $categorieMunition->id;
        $callibreCat = CallibreCat::create($validated);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Création calibre catégorie',
            'description'=> "L'utilisateur a créé un calibre: {$callibreCat->calibre_cat} pour la catégorie: {$categorieMunition->nom_cat_munition}",
        ]);

        return redirect()->route('admin.callibres_cat.index', $categorieMunition)
                        ->with('success', 'Calibre créé avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CategorieMunition $categorieMunition, CallibreCat $callibreCat)
    {
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Consultation calibre catégorie',
            'description'=> "L'utilisateur a consulté le calibre: {$callibreCat->calibre_cat}",
        ]);

        return view('admin.callibres_cat.show', compact('callibreCat', 'categorieMunition'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CategorieMunition $categorieMunition, CallibreCat $callibreCat)
    {
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Édition calibre catégorie',
            'description'=> "L'utilisateur est en train d'éditer le calibre: {$callibreCat->calibre_cat}",
        ]);

        return view('admin.callibres_cat.edit', compact('callibreCat', 'categorieMunition'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategorieMunition $categorieMunition, CallibreCat $callibreCat)
    {
        $validated = $request->validate([
            'calibre_cat'  => 'required|string|max:255',
            'obs_cat'      => 'nullable|string',
        ]);

        $callibreCat->update($validated);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Modification calibre catégorie',
            'description'=> "L'utilisateur a modifié le calibre: {$callibreCat->calibre_cat}",
        ]);

        return redirect()->route('admin.callibres_cat.index', $categorieMunition)
                        ->with('success', 'Calibre modifié avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategorieMunition $categorieMunition, CallibreCat $callibreCat)
    {
        $nom = $callibreCat->calibre_cat;
        $callibreCat->delete();

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Suppression calibre catégorie',
            'description'=> "L'utilisateur a supprimé le calibre: {$nom}",
        ]);

        return redirect()->route('admin.callibres_cat.index', $categorieMunition)
                        ->with('success', 'Calibre supprimé avec succès!');
    }

            public function getByCategorie($categorie_id)
    {
        $calibres = CallibreCat::where('categorie_munition_id', $categorie_id)
            ->select('id', 'calibre_cat')
            ->orderBy('calibre_cat')
            ->get();

        return response()->json($calibres);
    }
}
