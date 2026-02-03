<?php

namespace App\Http\Controllers\Admin;

use App\Models\Marque;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMarqueRequest;
use App\Http\Requests\UpdateMarqueRequest;
use App\Models\Activity;
use App\Traits\ImportExcelTrait;

class MarqueController extends Controller
{
    use ImportExcelTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $marques = Marque::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Marque',
            'description' => 'L\'utilisateur est sur la tables marque',
        ]);
        return view('admin.marques.index', compact('marques'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Marque',
            'description' => 'L’utilisateur est sur la page de creation d\'une marque',
        ]);
        return view('admin.marques.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMarqueRequest $request)
    {
        $data = $request->validated();

        // Vérification facultative pour éviter les doublons
        if (Marque::where('nomM', $data['nomM'])->exists()) {
            return back()->withErrors(['nomM' => 'Ce libellé existe déjà.'])->withInput();
        }

        Marque::create([
            'nomM' => $data['nomM'],
            'obsM' => $data['obsM'],
        ]);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Marque',
            'description' => 'L’utilisateur crée une nouvelle marque',
            ]);
        return redirect()->route('admin.marques.index')->with('success', 'marque créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Marque $marque)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Marque $marque)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Marque',
            'description' => 'L’utilisateur est sur la page de modification d\'une marque',
            ]);
        return view('admin.marques.edit', compact('marque'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMarqueRequest $request, $id)
    {
        $marque = Marque::findOrFail($id);

    $marque->update([
        'nomM' => $request->nomM,
        'obsM' => $request->obsM,
    ]);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Marque',
            'description' => 'L’utilisateur modifi la marque',
            ]);
    return redirect()->route('admin.marques.index')->with('success', 'Marque mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marque $marque)
    {
        $marque->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Marque',
            'description' => 'L’utilisateur supprime une marque',
            ]);
        return back()->with('error', 'Marque supprimer avec succès?');
    }

    // Méthodes d'importation Excel
    protected function getModelName(): string
    {
        return 'Marques de Véhicules';
    }

    protected function getModelClass(): string
    {
        return Marque::class;
    }

    protected function getImportFields(): array
    {
        return [
            ['label' => 'Nom de la Marque', 'column' => 'nomM', 'example' => 'Toyota'],
        ];
    }

    protected function getImportRules(): array
    {
        return [
            'nomM' => 'required|string|max:255',
        ];
    }

    protected function getIndexRoute(): string
    {
        return 'admin.marques.index';
    }

    protected function checkDuplicate(array $data): bool
    {
        return Marque::where('nomM', $data['nomM'])->exists();
    }
}
