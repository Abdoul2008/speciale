<?php

namespace App\Http\Controllers\Utilisateur;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Munition;
use App\Models\MunitionCompte;

class MunitionCompteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($munitionId)
    {
        $munition = Munition::findOrFail($munitionId);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création d\'une munition compte',
            'description' => "L'utilisateur est sur la page de creation d\'une munition",
        ]);
        return view('utilisateur.munitions.createcompte', compact('munition',));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'munition_id'   => ['required', 'exists:munitions,id'],
            'cat_nom'       => ['required', 'array'],
            'cat_nom.*'     => ['required', 'string', 'max:255'],
            'nombre'        => ['required', 'array'],
            'nombre.*'      => ['required', 'integer', 'min:1'],
        ]);

        // Boucle sur les entrées pour enregistrer chaque unité
        foreach ($validated['cat_nom'] as $index => $nomUnite) {
            MunitionCompte::create([
                'munition_id' => $validated['munition_id'],
                'cat_nom'     => $nomUnite,
                'nombre'      => $validated['nombre'][$index],
            ]);
        }

        // Redirection avec message
        return redirect()->route('utilisateur.munitions.create')->with('success', 'Munition(s) enregistrée(s) avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($munitionId)
    {
        $munition = Munition::with('munitionComptes')->findOrFail($munitionId);
    return view('utilisateur.munitions.editcompte', compact('munition'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $munitionId)
    {
        $validated = $request->validate([
            'cat_nom.*' => ['required', 'string', 'max:255'],
            'nombre.*' => ['required', 'integer', 'min:1'],
        ]);

        // Supprimer les anciens comptes pour cette munition
        MunitionCompte::where('munition_id', $munitionId)->delete();

        // Réinsérer les nouvelles valeurs
        foreach ($request->cat_nom as $index => $nom) {
            MunitionCompte::create([
                'munition_id' => $munitionId,
                'cat_nom' => $nom,
                'nombre' => $request->nombre[$index],
            ]);
        }

        return redirect()->route('utilisateur.munitions.index')->with('success', 'Unités mises à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

}
