<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TypeArme;
use App\Http\Requests\StoreTypeArmeRequest;
use App\Http\Requests\UpdateTypeArmeRequest;
use App\Traits\ImportExcelTrait;

class TypeArmeController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $typearmes = Typearme::all();
      return view('admin.typearmes.index',compact('typearmes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.typearmes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTypeArmeRequest $request)
    {
           $data = $request->validated();

        // Vérification facultative pour éviter les doublons
        if (Typearme::where('libelleTypearme', $data['libelleTypearme'])->exists()) {
            return back()->withErrors(['libelle' => 'Ce libellé existe déjà.'])->withInput();
        }

        Typearme::create([
            'libelleTypearme' => $data['libelleTypearme'],
            'nomTypearme' => $data['nomTypearme'],
        ]);

        return redirect()->route('admin.typearmes.index')->with('success', 'TypeArme créé avec succès.');

    }

    /**
     * Display the specified resource.
     */
    public function show(TypeArme $typeArme)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Typearme $typearme)
    {
        return view ('admin.typearmes.edit',compact('typearme'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTypeArmeRequest $request, $id)
    {
         $typearme = Typearme::findOrFail($id);

         $typearme->update([
        'libelleTypearme' => $request->libelleTypearme,
        'nomTypearme' => $request->nomTypearme,
    ]);

    return redirect()->route('admin.typearmes.index')->with('success', 'Type Arme mis à jour avec succès.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Typearme $typearme)
    {
        $typearme->delete();
        return back()->with('error','Type Arme supprimé avec succès');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Types d\'Armes';
    }

    protected function getModelClass(): string
    {
        return TypeArme::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Libellé', 'column' => 'libelleTypearme', 'example' => 'TA1'],
            ['label' => 'Nom du Type', 'column' => 'nomTypearme', 'example' => 'Pistolet'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'libelleTypearme' => 'required|string|max:255',
            'nomTypearme' => 'required|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.typearmes.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return TypeArme::where('libelleTypearme', $data['libelleTypearme'])->exists();
    }
}
