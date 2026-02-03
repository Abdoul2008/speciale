<?php

namespace App\Http\Controllers\Admin;

use App\Models\Type;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePermiRequest;
use App\Http\Requests\UpdatePermiRequest;
use App\Models\Activity;
use App\Models\Permi;
use App\Traits\ImportExcelTrait;

class PermiController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permis = Permi::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Permis de conduire',
            'description' => 'L\'utilisateur est sur la tables Permis de conduire',
        ]);
        return view('admin.permis.index', compact('permis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Permis de conduire',
            'description' => 'L’utilisateur est sur la page de creation d\'un permis de conduire',
        ]);
        return view('admin.permis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePermiRequest $request)
    {
        $data = $request->validated();

        // Vérification facultative pour éviter les doublons
        if (Type::where('nomPermi', $data['nomPermi'])->exists()) {
            return back()->withErrors(['nomPermi' => 'Ce libellé existe déjà.'])->withInput();
        }

        Type::create([
            'nomPermi' => $data['nomPermi'],
            'obsPermi' => $data['obsPermi'],
        ]);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Permis de conduire',
            'description' => 'L’utilisateur crée une nouveau permis de conduire',
        ]);
        return redirect()->route('admin.permis.index')->with('success', 'Permi créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permi $permi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permi $permi)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Permis de conduire',
            'description' => 'L’utilisateur est sur la page de modification d\'un permis de conduire',
        ]);
        return view('admin.permis.edit', compact('permi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePermiRequest $request, $id)
    {
        $type = Type::findOrFail($id);

    $type->update([
        'nomPermi' => $request->nomPermi,
        'obsPermi' => $request->obsPermi,
    ]);
    Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Permis de conduire',
            'description' => 'L’utilisateur modifi le permis de conduire',
        ]);
    return redirect()->route('admin.permis.index')->with('success', 'Permi mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permi $permi)
    {
        $permi->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Permis de conduire',
            'description' => 'L’utilisateur supprime un permis de conduire',
        ]);
        return back()->with('error', 'Permis de conduire supprimer avec succès?');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Permis de Conduire';
    }

    protected function getModelClass(): string
    {
        return Permi::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Nom du Permis', 'column' => 'nomPermi', 'example' => 'Permis B'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'nomPermi' => 'required|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.permis.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return Permi::where('nomPermi', $data['nomPermi'])->exists();
    }
}
