<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Type;
use App\Models\Marque;
use App\Models\Modele;
use App\Models\Service;
use App\Models\Maintenance;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Vehicule;
use App\Http\Requests\StoreMaintenanceRequest;
use App\Http\Requests\UpdateMaintenanceRequest;
use App\Models\Activity;
use App\Models\SuiviMaintenance;

class MaintenanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vehicules = Vehicule::all();
        $maintenances = Maintenance::all();
        $services = Service::all();
        $engin = SuiviMaintenance::all();
        Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'Maintenance de vehicules ',
                            'description' => 'L\'utilisateur a consulté la liste des Maintenances de vehicules',
                        ]);
        return view('utilisateur.maintenances.index', compact('maintenances','engin','vehicules', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            $userId = auth()->id();

    // Filtrer par utilisateur connecté pour ne voir que ses maintenances
    $maintenances = Maintenance::where('user_id', $userId)->with('vehicules', 'suivi')->get();
        $vehicules = Vehicule::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création d\'une Maintenance',
            'description' => "L'utilisateur est sur la page de creation d\'une Maintenance",
        ]);
        return view('utilisateur.maintenances.create', compact('vehicules', 'services','maintenances'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreMaintenanceRequest $request)
{
    // Validation des données du formulaire
    $validated = $request->validate([
        'chassis_maint'   => ['nullable', 'string', 'max:255'],
        'immat_maint'  => ['nullable', 'string', 'max:255'],
        'date_maint' => ['required', 'date'],
        'inco'             => ['required', 'string', 'max:255'],
        'service_id'       => ['nullable', 'exists:services,id'],
        'vehicule_id'        => ['nullable', 'exists:vehicules,id'],
        'panne'          => ['nullable', 'string', 'max:255'],
        'observe_maint'      => ['nullable', 'string'],
        'autre2'       => ['nullable', 'string', 'max:255'],
    ]);
    // Ajouter manuellement l'user_id (id de l'utilisateur connecté)
    $validated['user_id'] = Auth::id();
    // Création du véhicule avec les données validées et la photo, si présente
    Maintenance::create($validated);
Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Création de maintenance',
    'description' => "L'utilisateur a créé une maintenance pour le véhicule ID : {$validated['vehicule_id']}",
]);
    // Redirection avec un message de succès
    return redirect()->route('utilisateur.maintenances.create')->with('success', 'Maintenances enregistré avec succès');
}


    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $maintenance = Maintenance::find($id);
        $vehicules = Vehicule::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation de maintenance',
            'description' => "L'utilisateur a consulté la maintenance ID : {$maintenance->id}",
        ]);
        return view('utilisateur.maintenances.show', compact('vehicules', 'maintenance', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Maintenance $maintenance)
    {
        $vehicules = Vehicule::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification d\'une Maintenance',
            'description' => "L'utilisateur est sur la page de modification d\'une Maintenance",
        ]);
        return view('utilisateur.maintenances.edit', compact('vehicules', 'maintenance', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateMaintenanceRequest $request, $id)
{
    $maintenance = Maintenance::findOrFail($id);

   

    // Mets à jour les autres champs
    $maintenance->update([
        'chassis_maint'   => $request->chassis_maint,
        'immat_maint'  => $request->immat_maint,
        'service_id'       => $request->service_id,
        'vehicule_id'        => $request->vehicule_id,
        'inco'          => $request->inco,
        'panne'       => $request->panne,
        'date_maint' => $request->date_maint,
        'observe_maint'      => $request->observe_maint,
        'autre2'             => $request->autre2,
        'user_id'          => Auth::id(), // <- ID de l'utilisateur connecté

    ]);

Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Mise à jour de maintenance',
    'description' => "L'utilisateur a modifié la maintenance ID : {$maintenance->id} pour le véhicule ID : {$maintenance->vehicule_id}",
]);
    return to_route('utilisateur.maintenances.index')->with('success', 'Maintenance mis à jour avec succès');
}

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();
        Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Suppression de maintenance',
    'description' => "L'utilisateur a supprimé la maintenance ID : {$maintenance->id}",
]);
        return back()->with('error', 'Maintenance supprimer avec succès');
    }

    
}
