<?php

namespace App\Http\Controllers\Utilisateur;

use App\Http\Controllers\Controller;
use App\Models\AffectationInformatique;
use App\Models\Informatique;
use App\Models\Service;
use App\Models\User;
use App\Models\Grade;
use App\Models\Initiale;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AffectationInformatiqueController extends Controller
{
    public function index()
    {
        $affectations = AffectationInformatique::with(['informatique.typeinfo', 'service', 'user', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        Activity::create([
            'action' => 'Consultation',
            'description' => 'Consultation de la liste des affectations informatiques',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_informatiques.index', compact('affectations'));
    }

    public function create()
    {
        // Récupérer uniquement les matériels non affectés ou dont l'affectation est inactive
        $informatiques = Informatique::with('typeinfo')
            ->whereDoesntHave('affectations', function($query) {
                $query->where('is_active', true);
            })
            ->orWhereHas('affectations', function($query) {
                $query->where('is_active', false);
            })
            ->get();

        $services = Service::orderBy('nom')->get();
        $users = User::orderBy('name')->get();
        $grades = Grade::orderBy('nomGrade')->get();

        Activity::create([
            'action' => 'Accès formulaire',
            'description' => 'Accès au formulaire de création d\'affectation informatique',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_informatiques.create', compact('informatiques', 'services', 'users', 'grades'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'informatique_id' => 'required|exists:informatiques,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'grade' => 'nullable|string|max:255',
            'fonction' => 'nullable|string|max:255',
            'service_id' => 'required|exists:services,id',
            'date_affectation' => 'required|date',
            'observation' => 'nullable|string',
        ]);

        $validated['is_active'] = true;
        $validated['created_by'] = Auth::id();

        $affectation = AffectationInformatique::create($validated);

        Activity::create([
            'action' => 'Création',
            'description' => 'Création d\'une nouvelle affectation informatique pour ' . $validated['nom'] . ' ' . $validated['prenom'] . ' (ID: ' . $affectation->id . ')',
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('utilisateur.affectation-informatiques.index')
            ->with('success', 'Affectation créée avec succès.');
    }

    public function show($id)
    {
        $affectation = AffectationInformatique::with(['informatique.typeinfo', 'service', 'user', 'createdBy', 'updatedBy'])
            ->findOrFail($id);

        Activity::create([
            'action' => 'Consultation',
            'description' => 'Consultation des détails de l\'affectation informatique (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_informatiques.show', compact('affectation'));
    }

    public function edit($id)
    {
        $affectation = AffectationInformatique::findOrFail($id);
        $informatiques = Informatique::with('typeinfo')->get();
        $services = Service::orderBy('nom')->get();
        $users = User::orderBy('name')->get();
        $grades = Grade::orderBy('nomGrade')->get();

        Activity::create([
            'action' => 'Accès formulaire',
            'description' => 'Accès au formulaire de modification de l\'affectation informatique (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_informatiques.edit', compact('affectation', 'informatiques', 'services', 'users', 'grades'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'informatique_id' => 'required|exists:informatiques,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'grade' => 'nullable|string|max:255',
            'fonction' => 'nullable|string|max:255',
            'service_id' => 'required|exists:services,id',
            'date_affectation' => 'required|date',
            'observation' => 'nullable|string',
        ]);

        $affectation = AffectationInformatique::findOrFail($id);
        $validated['updated_by'] = Auth::id();
        $affectation->update($validated);

        Activity::create([
            'action' => 'Modification',
            'description' => 'Modification de l\'affectation informatique (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('utilisateur.affectation-informatiques.index')
            ->with('success', 'Affectation mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $affectation = AffectationInformatique::findOrFail($id);
        $affectation->delete();

        Activity::create([
            'action' => 'Suppression',
            'description' => 'Suppression de l\'affectation informatique (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('utilisateur.affectation-informatiques.index')
            ->with('success', 'Affectation supprimée avec succès.');
    }

    public function reintegrer($id)
    {
        $affectation = AffectationInformatique::findOrFail($id);

        $affectation->update([
            'date_reintegration' => now()->format('Y-m-d'),
            'is_active' => false,
            'updated_by' => Auth::id(),
        ]);

        Activity::create([
            'action' => 'Réintégration',
            'description' => 'Réintégration du matériel informatique (Affectation ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('utilisateur.affectation-informatiques.index')
            ->with('success', 'Matériel réintégré avec succès.');
    }

    public function print($id)
    {
        $affectation = AffectationInformatique::with(['informatique.typeinfo', 'informatique.caracteristique', 'service', 'createdBy'])
            ->findOrFail($id);

        $initiales = Initiale::first();

        Activity::create([
            'action' => 'Impression',
            'description' => 'Impression du BE d\'affectation informatique (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_informatiques.print', compact('affectation', 'initiales'));
    }
}
