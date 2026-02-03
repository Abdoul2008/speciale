<?php

namespace App\Http\Controllers\Utilisateur;


use App\Models\Affectation;
use App\Models\Service;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAffectationRequest;
use App\Http\Requests\UpdateAffectationRequest;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use App\Traits\ExportableTrait;

class AffectationController extends Controller
{
    use ExportableTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $vehicules = Vehicule::all();
        $query = Affectation::query();

        // Filtrer par recherche
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $query->whereHas('services', function ($q) use ($search) {
                $q->where('libelle', 'ilike', '%' . $search . '%');
            })->orWhere('date_affect', 'ilike', '%' . $search . '%');
        }

        $affectations = $query->get();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a consulté la liste des affectations',
        ]);
        return view('utilisateur.affectations.index', compact('vehicules','affectations', 'services'));
    }

    /**
     * Exporte les affectations en Excel ou TXT
     */
    public function export(Request $request)
    {
        $query = Affectation::query();

        // Appliquer le filtre si présent
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $query->whereHas('services', function ($q) use ($search) {
                $q->where('libelle', 'ilike', '%' . $search . '%');
            })->orWhere('date_affect', 'ilike', '%' . $search . '%');
        }

        $affectations = $query->get();
        $format = $request->input('format', 'excel');
        $filename = 'affectations_' . date('Y-m-d_H-i-s');

        // Pour l'export, on va créer une version "plate" avec les vehicules listés
        $data = [];
        foreach ($affectations as $aff) {
            foreach ($aff->vehicules as $vehicule) {
                $data[] = (object)[
                    'service' => $aff->services->libelle ?? '',
                    'numero_chassis' => $vehicule->numero_chassis,
                    'immatriculation' => $vehicule->immatriculation,
                    'date_affect' => $aff->date_affect,
                    'observe_affect' => $aff->observe_affect,
                ];
            }
        }

        $headers = ['service', 'numero_chassis', 'immatriculation', 'date_affect', 'observe_affect'];

        if ($format === 'txt') {
            return $this->exportToTxt($data, $filename, $headers);
        } else {
            return $this->exportToExcel($data, $filename, $headers);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userId = Auth::id(); // récupère l'ID de l'utilisateur connecté
    $affectations = Affectation::where('user_id', $userId)->with(['services', 'vehicules.marques'])->get();
        // $vehicules = Vehicule::where('is_affecte', false)->get();
                $vehicules = Vehicule::where('is_affecte', false)
            ->whereDoesntHave('affectationActive')
            ->where(function ($query) {
                $query->whereDoesntHave('bons')
                    ->orWhereHas('bons', function ($q) {
                        $q->where('etat_bon', 'reintegrer');
                    });
            })
            ->get();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a ouvert le formulaire de création d\'une affectation',
        ]);
        return view('utilisateur.affectations.create', compact('vehicules', 'services','affectations'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreAffectationRequest $request)
{
    // Récupérer les données validées
    $validated = $request->validated();

    // Récupérer le tableau des IDs de véhicules
    $vehiculeIds = $validated['vehicule_id'];

    // Créer UNE SEULE affectation pour le service/date/observation
    $affectation = Affectation::create([
        'service_id'       => $validated['service_id'],
        'date_affect'      => $validated['date_affect'],
        'observe_affect'   => $validated['observe_affect'],
        'is_active'        => true,
        'user_id'          => Auth::id(),
    ]);

    // Compteur et erreurs
    $successCount = 0;
    $errorVehicules = [];

    // Attacher les véhicules via la relation many-to-many
    foreach ($vehiculeIds as $vehiculeId) {
        $vehicule = Vehicule::find($vehiculeId);

        // Vérifie s'il est déjà en cours d'affectation (collection non vide)
        if ($vehicule->affectationActive->count() > 0) {
            $errorVehicules[] = $vehicule->numero_chassis . ' (' . $vehicule->immatriculation . ')';
            continue;
        }

        // Attacher le véhicule à l'affectation via la table pivot
        $affectation->vehicules()->attach($vehiculeId);

        // Marquer le véhicule comme affecté
        $vehicule->update(['is_affecte' => true]);
        $successCount++;

        // Enregistrer l'activité pour chaque véhicule
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a enregistré une nouvelle affectation (Affectation ID : ' . $affectation->id . ', Véhicule ID : ' . $vehiculeId . ')',
        ]);
    }

    // Si tous les véhicules ont échoué, supprimer l'affectation créée
    if ($successCount === 0) {
        $affectation->delete();
        $message = 'Aucun véhicule n\'a pu être affecté. ' . implode(', ', $errorVehicules);
        return redirect()->route('utilisateur.affectations.create')
            ->with('error', $message);
    }

    // Préparer le message de réponse
    $message = $successCount . ' véhicule(s) affecté(s) avec succès dans une nouvelle affectation.';
    if (!empty($errorVehicules)) {
        $message .= ' Les véhicules suivants étaient déjà affectés : ' . implode(', ', $errorVehicules);
    }

    return redirect()->route('utilisateur.affectations.create')
        ->with('success', $message);
}






    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $affectation = Affectation::find($id);
        $vehicules = Vehicule::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a consulté les détails de l\'affectation ID : ' . $id,
        ]);
        return view('utilisateur.affectations.show', compact('vehicules', 'affectation', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Affectation $affectation)
    {
        $vehicules = Vehicule::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Affectation',
            'description' => 'L\'utilisateur a ouvert le formulaire d\'édition de l\'affectation ID : ' . $affectation->id,
        ]);
        return view('utilisateur.affectations.edit', compact('vehicules',  'affectation', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateAffectationRequest $request, $id)
{
    $affectation = Affectation::findOrFail($id);

    // Récupérer les données validées
    $validated = $request->validated();

    // Récupérer le tableau des IDs de véhicules
    $vehiculeIds = is_array($validated['vehicule_id']) ? $validated['vehicule_id'] : [$validated['vehicule_id']];

    // Récupérer les anciens véhicules pour les marquer comme non affectés
    $anciensVehiculeIds = $affectation->vehicules()->pluck('vehicule_id')->toArray();

    // Compteur et erreurs
    $successCount = 0;
    $errorVehicules = [];

    // Vérifier les nouveaux véhicules avant d'appliquer les changements
    foreach ($vehiculeIds as $vehiculeId) {
        $vehicule = Vehicule::find($vehiculeId);

        // Vérifie s'il est déjà en cours d'affectation ailleurs
        $affectationExistante = $vehicule->affectationActive;
        // Pour many-to-many, on vérifie si la collection n'est pas vide ET n'appartient pas à cette affectation
        if ($affectationExistante->count() > 0 && !$affectationExistante->contains('id', $affectation->id)) {
            $errorVehicules[] = $vehicule->numero_chassis . ' (' . $vehicule->immatriculation . ')';
        }
    }

    // Marquer les anciens véhicules comme non affectés
    foreach ($anciensVehiculeIds as $vehiculeId) {
        $vehicule = Vehicule::find($vehiculeId);
        if ($vehicule && !in_array($vehiculeId, $vehiculeIds)) {
            $vehicule->update(['is_affecte' => false]);
        }
    }

    // Mettre à jour l'affectation
    $affectation->update([
        'service_id'       => $validated['service_id'],
        'date_affect'      => $validated['date_affect'],
        'observe_affect'   => $validated['observe_affect'],
        'user_id'          => Auth::id(),
    ]);

    // Synchroniser les véhicules via la table pivot
    $affectation->vehicules()->sync($vehiculeIds);

    // Marquer les nouveaux véhicules comme affectés
    foreach ($vehiculeIds as $vehiculeId) {
        $vehicule = Vehicule::find($vehiculeId);
        if ($vehicule) {
            $vehicule->update(['is_affecte' => true]);
            $successCount++;
        }
    }

    // Enregistrer l'activité
    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Affectation',
        'description' => 'L\'utilisateur a modifié l\'affectation ID : ' . $affectation->id,
    ]);

    // Préparer le message de réponse
    $message = 'Affectation mise à jour avec succès.';
    if (!empty($errorVehicules)) {
        $message .= ' Les véhicules suivants étaient déjà affectés : ' . implode(', ', $errorVehicules);
    }

    return to_route('utilisateur.affectations.index')->with('success', $message);
}



    /**
     * Remove the specified resource from storage.
     */
public function destroy(Affectation $affectation)
{
    // Marquer tous les véhicules liés comme non affectés
    foreach ($affectation->vehicules as $vehicule) {
        $vehicule->update(['is_affecte' => false]);
    }

    // Détacher les véhicules de l'affectation (supprime les lignes de la table pivot)
    $affectation->vehicules()->detach();

    // Supprimer l'affectation
    $affectation->delete();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Affectation',
        'description' => 'L\'utilisateur a supprimé l\'affectation ID : ' . $affectation->id,
    ]);

    return back()->with('success', 'Affectation supprimée avec succès.');
}


public function reintegration($id)
{
    $affectation = Affectation::findOrFail($id);

    $affectation->is_active = false;
    $affectation->date_reint = now(); // Ajoute la date du jour
    $affectation->save();
    Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Affectation',
    'description' => 'L\'utilisateur a réintégré le véhicule affecté (Affectation ID : ' . $affectation->id . ')',
]);
    return redirect()->back()->with('success', 'Véhicule réintégré avec succès.');
}


}
