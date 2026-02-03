<?php

namespace App\Http\Controllers\Utilisateur;

use App\Http\Controllers\Controller;
use App\Models\AffectationTransmission;
use App\Models\Transmission;
use App\Models\Service;
use App\Models\User;
use App\Models\Grade;
use App\Models\Initiale;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AffectationTransmissionController extends Controller
{
    public function index()
    {
        $affectations = AffectationTransmission::with(['transmission.typeTransmission', 'service', 'createdBy'])
            ->orderBy('created_at', 'desc')
            ->get();

        Activity::create([
            'action' => 'Consultation',
            'description' => 'Consultation de la liste des affectations de transmission',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_transmissions.index', compact('affectations'));
    }

    public function create()
    {
        $transmissions = Transmission::with('typeTransmission')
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
            'description' => 'Accès au formulaire de création d\'affectation de transmission',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_transmissions.create', compact('transmissions', 'services', 'users', 'grades'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'transmission_id' => 'required|exists:transmissions,id',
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

        $affectation = AffectationTransmission::create($validated);

        Activity::create([
            'action' => 'Création',
            'description' => 'Création d\'une nouvelle affectation de transmission pour ' . $validated['nom'] . ' ' . $validated['prenom'] . ' (ID: ' . $affectation->id . ')',
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('utilisateur.affectation-transmissions.index')
            ->with('success', 'Affectation créée avec succès.');
    }

    public function show($id)
    {
        $affectation = AffectationTransmission::with(['transmission.typeTransmission', 'service', 'createdBy', 'updatedBy'])
            ->findOrFail($id);

        Activity::create([
            'action' => 'Consultation',
            'description' => 'Consultation des détails de l\'affectation de transmission (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_transmissions.show', compact('affectation'));
    }

    public function edit($id)
    {
        $affectation = AffectationTransmission::findOrFail($id);
        $transmissions = Transmission::with('typeTransmission')->get();
        $services = Service::orderBy('nom')->get();
        $users = User::orderBy('name')->get();
        $grades = Grade::orderBy('nomGrade')->get();

        Activity::create([
            'action' => 'Accès formulaire',
            'description' => 'Accès au formulaire de modification de l\'affectation de transmission (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_transmissions.edit', compact('affectation', 'transmissions', 'services', 'users', 'grades'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'transmission_id' => 'required|exists:transmissions,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'grade' => 'nullable|string|max:255',
            'fonction' => 'nullable|string|max:255',
            'service_id' => 'required|exists:services,id',
            'date_affectation' => 'required|date',
            'observation' => 'nullable|string',
        ]);

        $affectation = AffectationTransmission::findOrFail($id);
        $validated['updated_by'] = Auth::id();
        $affectation->update($validated);

        Activity::create([
            'action' => 'Modification',
            'description' => 'Modification de l\'affectation de transmission (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('utilisateur.affectation-transmissions.index')
            ->with('success', 'Affectation mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $affectation = AffectationTransmission::findOrFail($id);
        $affectation->delete();

        Activity::create([
            'action' => 'Suppression',
            'description' => 'Suppression de l\'affectation de transmission (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('utilisateur.affectation-transmissions.index')
            ->with('success', 'Affectation supprimée avec succès.');
    }

    public function print($id)
    {
        $affectation = AffectationTransmission::with([
            'transmission.typeTransmission',
            'transmission.caracteristique',
            'service'
        ])->findOrFail($id);

        $initiales = Initiale::first();

        Activity::create([
            'action' => 'Impression',
            'description' => 'Impression du BE pour l\'affectation de transmission (ID: ' . $id . ')',
            'user_id' => Auth::id(),
        ]);

        return view('utilisateur.affectation_transmissions.print', compact('affectation', 'initiales'));
    }
}
