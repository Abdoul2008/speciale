<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Service;
use App\Models\TypeTransmission;
use App\Models\Transmission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Activity;

class TransmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transmissions = Transmission::all();
        $typeTransmissions = TypeTransmission::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Matériel Transmission',
            'description' => 'L\'utilisateur a consulté la liste des Matériels de Transmission',
        ]);
        return view('utilisateur.transmissions.index', compact('transmissions', 'typeTransmissions', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $typeTransmissions = TypeTransmission::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de matériel transmission',
            'description' => "L'utilisateur est sur la page de création d'un matériel de transmission",
        ]);
        return view('utilisateur.transmissions.create', compact('typeTransmissions', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_serie' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            'marque' => ['nullable', 'string', 'max:255'],
            'modele' => ['nullable', 'string', 'max:255'],
            'date_acquisition' => ['required', 'date'],
            'etat' => ['required', 'string', 'max:255'],
            'service_id' => ['nullable', 'exists:services,id'],
            'type_transmission_id' => ['nullable', 'exists:type_transmissions,id'],
            'couleur' => ['nullable', 'string', 'max:255'],
            'provenance' => ['nullable', 'string', 'max:255'],
            'observation' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('photo')) {
            $originalName = $request->file('photo')->getClientOriginalName();
            $photoPath = $request->file('photo')->storeAs('transmissions', $originalName, 'public');
            $validated['photo'] = $photoPath;
        }

        Transmission::create($validated);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de matériel transmission',
            'description' => "Matériel créé : N° série = {$validated['numero_serie']}, Désignation = {$validated['designation']}",
        ]);

        return redirect()->route('utilisateur.transmissions.create')->with('success', 'Matériel de transmission enregistré avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $transmission = Transmission::findOrFail($id);
        $typeTransmissions = TypeTransmission::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation de matériel transmission',
            'description' => "Consultation du matériel ID = {$transmission->id}, N° série = {$transmission->numero_serie}",
        ]);
        return view('utilisateur.transmissions.show', compact('transmission', 'typeTransmissions', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transmission $transmission)
    {
        $typeTransmissions = TypeTransmission::all();
        $services = Service::orderBy('nom')->get();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de matériel transmission',
            'description' => "L'utilisateur est sur la page de modification d'un matériel de transmission",
        ]);
        return view('utilisateur.transmissions.edit', compact('transmission', 'typeTransmissions', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $transmission = Transmission::findOrFail($id);

        if ($request->hasFile('photo')) {
            if ($transmission->photo && Storage::disk('public')->exists($transmission->photo)) {
                Storage::disk('public')->delete($transmission->photo);
            }

            $originalName = $request->file('photo')->getClientOriginalName();
            $photoPath = $request->file('photo')->storeAs('transmissions', $originalName, 'public');
            $transmission->photo = $photoPath;
        }

        $transmission->update([
            'numero_serie' => $request->numero_serie,
            'designation' => $request->designation,
            'marque' => $request->marque,
            'modele' => $request->modele,
            'service_id' => $request->service_id,
            'type_transmission_id' => $request->type_transmission_id,
            'couleur' => $request->couleur,
            'provenance' => $request->provenance,
            'etat' => $request->etat,
            'date_acquisition' => $request->date_acquisition,
            'observation' => $request->observation,
            'photo' => $transmission->photo,
            'user_id' => Auth::id(),
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de matériel transmission',
            'description' => "Matériel modifié : ID = {$transmission->id}, N° série = {$transmission->numero_serie}, Désignation = {$transmission->designation}",
        ]);

        return to_route('utilisateur.transmissions.index')->with('success', 'Matériel de transmission mis à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transmission $transmission)
    {
        $transmission->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de matériel transmission',
            'description' => "Matériel supprimé : ID = {$transmission->id}, N° série = {$transmission->numero_serie}",
        ]);
        return back()->with('error', 'Matériel de transmission supprimé avec succès');
    }
}
