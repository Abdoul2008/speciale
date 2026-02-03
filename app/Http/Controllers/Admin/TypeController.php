<?php

namespace App\Http\Controllers\Admin;

use App\Models\Type;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTypeRequest;
use App\Http\Requests\UpdateTypeRequest;
use App\Models\Activity;
use App\Traits\ImportExcelTrait;

class TypeController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $types = Type::all();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation des types',
            'description' => "L'utilisateur a consulté la liste des types de véhicules.",
        ]);

        return view('admin.types.index', compact('types'));
    }

    public function create()
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Accès à la création de type',
            'description' => "L'utilisateur a accédé au formulaire de création d’un type de véhicule.",
        ]);

        return view('admin.types.create');
    }

    public function store(StoreTypeRequest $request)
    {
        $data = $request->validated();

        if (Type::where('nomT', $data['nomT'])->exists()) {
            return back()->withErrors(['nomT' => 'Ce libellé existe déjà.'])->withInput();
        }

        $type = Type::create([
            'nomT' => $data['nomT'],
            'obsT' => $data['obsT'],
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de type',
            'description' => "L'utilisateur a créé le type : {$type->nomT} (obs : {$type->obsT})",
        ]);

        return redirect()->route('admin.types.index')->with('success', 'Type créé avec succès.');
    }

    public function edit(Type $type)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Édition de type',
            'description' => "L'utilisateur a accédé à l'édition du type : {$type->nomT}",
        ]);

        return view('admin.types.edit', compact('type'));
    }

    public function update(UpdateTypeRequest $request, $id)
    {
        $type = Type::findOrFail($id);

        $ancienNom = $type->nomT;
        $ancienneObs = $type->obsT;

        $type->update([
            'nomT' => $request->nomT,
            'obsT' => $request->obsT,
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de type',
            'description' => "L'utilisateur a mis à jour le type : {$ancienNom} (obs : {$ancienneObs}) → {$request->nomT} (obs : {$request->obsT})",
        ]);

        return redirect()->route('admin.types.index')->with('success', 'Type mis à jour avec succès.');
    }

    public function destroy(Type $type)
    {
        $nomT = $type->nomT;
        $obsT = $type->obsT;

        $type->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de type',
            'description' => "L'utilisateur a supprimé le type : {$nomT} (obs : {$obsT})",
        ]);

        return back()->with('error', 'Type supprimé avec succès.');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Types de Véhicules';
    }

    protected function getModelClass(): string
    {
        return Type::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Nom du Type', 'column' => 'nomT', 'example' => 'Voiture de Tourisme'],
            ['label' => 'Observation', 'column' => 'obsT', 'example' => '4 places'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'nomT' => 'required|string|max:255',
            'obsT' => 'nullable|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.types.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return Type::where('nomT', $data['nomT'])->exists();
    }
}
