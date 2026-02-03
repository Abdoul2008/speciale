<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Http\Requests\StoreCategorieRequest;
use App\Http\Requests\UpdateCategorieRequest;
use App\Traits\ImportExcelTrait;

class CategorieController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

      $categories = Categorie::all();
      return view('admin.categories.index',compact('categories'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategorieRequest $request)
    {
         $data = $request->validated();

        // Vérification facultative pour éviter les doublons
        if (Categorie::where('libelleCategorie', $data['libelleCategorie'])->exists()) {
            return back()->withErrors(['libelle' => 'Ce libellé existe déjà.'])->withInput();
        }

        Categorie::create([
            'libelleCategorie' => $data['libelleCategorie'],
            'nomCategorie' => $data['nomCategorie'],
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Categorie créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Categorie $categorie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categorie $categorie)
    {
      return view('admin.categories.edit',compact('categorie'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategorieRequest $request, $id)
    {
        $categorie = Categorie::findOrFail($id);

    $categorie->update([
        'libelleCategorie' => $request->libelleCategorie,
        'nomCategorie' => $request->nomCategorie,
    ]);

    return redirect()->route('admin.categories.index')->with('success', 'Categorie mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $categorie)
    {
         $categorie->delete();
        return back()->with('error', 'Categorie supprimer avec succès?');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Catégories d\'Armes';
    }

    protected function getModelClass(): string
    {
        return Categorie::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Libellé', 'column' => 'libelleCategorie', 'example' => 'CAT1'],
            ['label' => 'Nom de la Catégorie', 'column' => 'nomCategorie', 'example' => 'Armes de guerre'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'libelleCategorie' => 'required|string|max:255',
            'nomCategorie' => 'required|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.categories.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return Categorie::where('libelleCategorie', $data['libelleCategorie'])->exists();
    }
}
