<?php

namespace App\Http\Controllers\Admin;

use App\Models\TypeTransmission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Activity;
use App\Traits\ImportExcelTrait;

class TypeTransmissionController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $typeTransmissions = TypeTransmission::all();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation des types matériels transmission',
            'description' => "L'utilisateur a consulté la liste des types matériels de transmission.",
        ]);

        return view('admin.typetransmissions.index', compact('typeTransmissions'));
    }

    public function create()
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Accès à la création de type transmission',
            'description' => "L'utilisateur a accédé au formulaire de création d'un type de transmission.",
        ]);

        return view('admin.typetransmissions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomtype' => 'required|string|max:255|unique:type_transmissions,nomtype',
            'observation' => 'nullable|string',
        ]);

        $typeTransmission = TypeTransmission::create([
            'nomtype' => $data['nomtype'],
            'observation' => $data['observation'] ?? null,
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de type transmission',
            'description' => "L'utilisateur a créé le type : {$typeTransmission->nomtype}",
        ]);

        return redirect()->route('admin.typetransmissions.index')->with('success', 'Type Matériel de transmission créé avec succès.');
    }

    public function edit(TypeTransmission $typetransmission)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Édition de type transmission',
            'description' => "L'utilisateur a accédé à l'édition du type : {$typetransmission->nomtype}",
        ]);

        return view('admin.typetransmissions.edit', compact('typetransmission'));
    }

    public function update(Request $request, $id)
    {
        $typetransmission = TypeTransmission::findOrFail($id);

        $request->validate([
            'nomtype' => 'required|string|max:255|unique:type_transmissions,nomtype,' . $id,
            'observation' => 'nullable|string',
        ]);

        $ancienNom = $typetransmission->nomtype;

        $typetransmission->update([
            'nomtype' => $request->nomtype,
            'observation' => $request->observation,
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de type transmission',
            'description' => "L'utilisateur a mis à jour le type : {$ancienNom} → {$request->nomtype}",
        ]);

        return redirect()->route('admin.typetransmissions.index')->with('success', 'Type Matériel de transmission mis à jour avec succès.');
    }

    public function destroy(TypeTransmission $typetransmission)
    {
        $nom = $typetransmission->nomtype;

        $typetransmission->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de type transmission',
            'description' => "L'utilisateur a supprimé le type : {$nom}",
        ]);

        return back()->with('error', 'Type Matériel de transmission supprimé avec succès.');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Types Matériel Transmission';
    }

    protected function getModelClass(): string
    {
        return TypeTransmission::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Nom du Type', 'column' => 'nomtype', 'example' => 'Radio VHF'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'nomtype' => 'required|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.typetransmissions.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return TypeTransmission::where('nomtype', $data['nomtype'])->exists();
    }
}
