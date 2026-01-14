<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Activity;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::all();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation des services',
            'description' => "L'utilisateur a consulté la liste des services.",
        ]);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Accès à la création de service',
            'description' => "L'utilisateur a accédé au formulaire de création de service.",
        ]);

        return view('admin.services.create');
    }

    public function store(StoreServiceRequest $request)
    {
        $data = $request->validated();

        if (Service::where('libelle', $data['libelle'])->exists()) {
            return back()->withErrors(['libelle' => 'Ce libellé existe déjà.'])->withInput();
        }

        $service = Service::create([
            'libelle' => $data['libelle'],
            'nom' => $data['nom'],
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de service',
            'description' => "L'utilisateur a créé le service : {$service->libelle} ({$service->nom})",
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service créé avec succès.');
    }

    public function edit(Service $service)
    {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Édition de service',
            'description' => "L'utilisateur a accédé à l'édition du service : {$service->libelle}",
        ]);

        return view('admin.services.edit', compact('service'));
    }

    public function update(UpdateServiceRequest $request, $id)
    {
        $service = Service::findOrFail($id);

        $oldLibelle = $service->libelle;
        $oldNom = $service->nom;

        $service->update([
            'libelle' => $request->libelle,
            'nom' => $request->nom,
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de service',
            'description' => "L'utilisateur a mis à jour le service : {$oldLibelle} ({$oldNom}) → {$request->libelle} ({$request->nom})",
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service mis à jour avec succès.');
    }

    public function destroy(Service $service)
    {
        $libelle = $service->libelle;
        $nom = $service->nom;

        $service->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de service',
            'description' => "L'utilisateur a supprimé le service : {$libelle} ({$nom})",
        ]);

        return back()->with('error', 'Service supprimé avec succès.');
    }
}
