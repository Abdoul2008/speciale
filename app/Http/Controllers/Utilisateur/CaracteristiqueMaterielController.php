<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Informatique;
use App\Models\Activity;
use App\Models\CaracteristiqueMateriel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaracteristiqueMaterielController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $caracteristiques = CaracteristiqueMateriel::with(['informatique', 'createdBy'])->orderBy('created_at', 'desc')->get();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation caractéristiques matériels',
            'description' => 'L\'utilisateur a consulté la liste des caractéristiques des matériels informatiques',
        ]);

        return view('utilisateur.caracteristiques.index', compact('caracteristiques'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $informatiques = Informatique::all();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création caractéristique matériel',
            'description' => 'L\'utilisateur est sur la page de création d\'une caractéristique de matériel',
        ]);

        return view('utilisateur.caracteristiques.create', compact('informatiques'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'informatique_id' => ['required', 'exists:informatiques,id'],
            'processeur' => ['nullable', 'string', 'max:255'],
            'ram' => ['nullable', 'string', 'max:255'],
            'disque' => ['nullable', 'string', 'max:255'],
            'taille_ecran' => ['nullable', 'string', 'max:255'],
            'systeme' => ['nullable', 'string', 'max:255'],
            'autres_details' => ['nullable', 'string'],
        ]);

        $validated['created_by'] = Auth::id();

        $caracteristique = CaracteristiqueMateriel::create($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création caractéristique matériel',
            'description' => "L'utilisateur a créé une caractéristique pour le matériel ID: {$caracteristique->informatique_id}",
        ]);

        return redirect()->route('utilisateur.caracteristiques.index')
            ->with('success', 'Caractéristiques du matériel enregistrées avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $caracteristique = CaracteristiqueMateriel::with(['informatique', 'createdBy', 'updatedBy'])->findOrFail($id);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation caractéristique matériel',
            'description' => "L'utilisateur a consulté la caractéristique ID: {$caracteristique->id}",
        ]);

        return view('utilisateur.caracteristiques.show', compact('caracteristique'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $caracteristique = CaracteristiqueMateriel::findOrFail($id);
        $informatiques = Informatique::all();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification caractéristique matériel',
            'description' => "L'utilisateur est sur la page de modification de la caractéristique ID: {$caracteristique->id}",
        ]);

        return view('utilisateur.caracteristiques.edit', compact('caracteristique', 'informatiques'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $caracteristique = CaracteristiqueMateriel::findOrFail($id);

        $validated = $request->validate([
            'informatique_id' => ['required', 'exists:informatiques,id'],
            'processeur' => ['nullable', 'string', 'max:255'],
            'ram' => ['nullable', 'string', 'max:255'],
            'disque' => ['nullable', 'string', 'max:255'],
            'taille_ecran' => ['nullable', 'string', 'max:255'],
            'systeme' => ['nullable', 'string', 'max:255'],
            'autres_details' => ['nullable', 'string'],
        ]);

        $validated['updated_by'] = Auth::id();

        $caracteristique->update($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour caractéristique matériel',
            'description' => "L'utilisateur a modifié la caractéristique ID: {$caracteristique->id}",
        ]);

        return redirect()->route('utilisateur.caracteristiques.index')
            ->with('success', 'Caractéristiques du matériel mises à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $caracteristique = CaracteristiqueMateriel::findOrFail($id);
        $caracteristique->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression caractéristique matériel',
            'description' => "L'utilisateur a supprimé la caractéristique ID: {$id}",
        ]);

        return back()->with('error', 'Caractéristique supprimée avec succès');
    }
}
