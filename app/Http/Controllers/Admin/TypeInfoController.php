<?php

namespace App\Http\Controllers\Admin;

use App\Models\TypeInfo;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTypeInfoRequest;
use App\Http\Requests\UpdateTypeInfoRequest;
use App\Models\Activity;
use App\Traits\ImportExcelTrait;

class TypeInfoController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
       public function index()
    {
        $typeinfos = TypeInfo::all();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation des types matériels informatiques',
            'description' => "L'utilisateur a consulté la liste des types matériels informatiques.",
        ]);

        return view('admin.typeinfos.index', compact('typeinfos'));
    }

    public function create()
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Accès à la création de type matériel',
            'description' => "L'utilisateur a accédé au formulaire de création d’un type de matériel informatique.",
        ]);

        return view('admin.typeinfos.create');
    }

    public function store(StoreTypeInfoRequest $request)
    {
        $data = $request->validated();

        if (TypeInfo::where('nomtypeinfo', $data['nomtypeinfo'])->exists()) {
            return back()->withErrors(['nomtypeinfo' => 'Ce libellé existe déjà.'])->withInput();
        }

        $typeInfo = TypeInfo::create([
            'nomtypeinfo' => $data['nomtypeinfo'],
            'obstypeinfo' => $data['obstypeinfo'],
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de type matériel',
            'description' => "L'utilisateur a créé le type : {$typeInfo->nomtypeinfo} (obs : {$typeInfo->obstypeinfo})",
        ]);

        return redirect()->route('admin.typeinfos.index')->with('success', 'Type Matériel informatique créé avec succès.');
    }

    public function edit(TypeInfo $typeinfo)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Édition de type matériel',
            'description' => "L'utilisateur a accédé à l'édition du type : {$typeinfo->nomtypeinfo}",
        ]);

        return view('admin.typeinfos.edit', compact('typeinfo'));
    }

    public function update(UpdateTypeInfoRequest $request, $id)
    {
        $typeinfo = TypeInfo::findOrFail($id);

        $ancienNom = $typeinfo->nomtypeinfo;
        $ancienneObs = $typeinfo->obstypeinfo;

        $typeinfo->update([
            'nomtypeinfo' => $request->nomtypeinfo,
            'obstypeinfo' => $request->obstypeinfo,
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de type matériel',
            'description' => "L'utilisateur a mis à jour le type : {$ancienNom} (obs : {$ancienneObs}) → {$request->nomtypeinfo} (obs : {$request->obstypeinfo})",
        ]);

        return redirect()->route('admin.typeinfos.index')->with('success', 'Type Matériel informatique mis à jour avec succès.');
    }

    public function destroy(TypeInfo $typeinfo)
    {
        $nom = $typeinfo->nomtypeinfo;
        $obs = $typeinfo->obstypeinfo;

        $typeinfo->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de type matériel',
            'description' => "L'utilisateur a supprimé le type : {$nom} (obs : {$obs})",
        ]);

        return back()->with('error', 'Type Matériel informatique supprimé avec succès.');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Types Matériel Informatique';
    }

    protected function getModelClass(): string
    {
        return TypeInfo::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Nom du Type', 'column' => 'nomtypeinfo', 'example' => 'Ordinateur Portable'],
            ['label' => 'Observation', 'column' => 'obstypeinfo', 'example' => 'Pour bureau'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'nomtypeinfo' => 'required|string|max:255',
            'obstypeinfo' => 'nullable|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.typeinfos.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return TypeInfo::where('nomtypeinfo', $data['nomtypeinfo'])->exists();
    }
}
