<?php

namespace App\Http\Controllers\Admin;

use App\Models\CategorieMunition;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use App\Traits\ImportExcelTrait;

class CategorieMunitionController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CategorieMunition::query();

        // Filtrer par recherche
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $query->where('nom_cat_munition', 'ilike', '%' . $search . '%');
        }

        $categoriesMunitions = $query->latest()->paginate(10);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Catégories Munitions',
            'description'=> "L'utilisateur a consulté la liste des catégories de munitions",
        ]);

        return view('admin.categorie_munitions.index', compact('categoriesMunitions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Création catégorie munition',
            'description'=> "L'utilisateur est sur la page de création d'une catégorie de munition",
        ]);

        return view('admin.categorie_munitions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_cat_munition'  => 'required|string|max:255',
            'obs_cat_munition'  => 'nullable|string',
        ]);

        $categorieMunition = CategorieMunition::create($validated);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Création catégorie munition',
            'description'=> "L'utilisateur a créé la catégorie de munition: {$categorieMunition->nom_cat_munition}",
        ]);

        return redirect()->route('admin.categorie_munitions.index')
                        ->with('success', 'Catégorie de munition créée avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show(CategorieMunition $categorieMunition)
    {
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Consultation catégorie munition',
            'description'=> "L'utilisateur a consulté la catégorie: {$categorieMunition->nom_cat_munition}",
        ]);

        return view('admin.categorie_munitions.show', compact('categorieMunition'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CategorieMunition $categorieMunition)
    {
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Édition catégorie munition',
            'description'=> "L'utilisateur est en train d'éditer: {$categorieMunition->nom_cat_munition}",
        ]);

        return view('admin.categorie_munitions.edit', compact('categorieMunition'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CategorieMunition $categorieMunition)
    {
        $validated = $request->validate([
            'nom_cat_munition'  => 'required|string|max:255',
            'obs_cat_munition'  => 'nullable|string',
        ]);

        $categorieMunition->update($validated);

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Modification catégorie munition',
            'description'=> "L'utilisateur a modifié la catégorie: {$categorieMunition->nom_cat_munition}",
        ]);

        return redirect()->route('admin.categorie_munitions.index')
                        ->with('success', 'Catégorie de munition modifiée avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategorieMunition $categorieMunition)
    {
        $nom = $categorieMunition->nom_cat_munition;
        $categorieMunition->delete();

        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Suppression catégorie munition',
            'description'=> "L'utilisateur a supprimé la catégorie: {$nom}",
        ]);

        return redirect()->route('admin.categorie_munitions.index')
                        ->with('success', 'Catégorie de munition supprimée avec succès!');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Catégories de Munitions';
    }

    protected function getModelClass(): string
    {
        return CategorieMunition::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Nom de la Catégorie', 'column' => 'nom_cat_munition', 'example' => 'Munitions de service'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'nom_cat_munition' => 'required|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.categorie_munitions.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return CategorieMunition::where('nom_cat_munition', $data['nom_cat_munition'])->exists();
    }
}
