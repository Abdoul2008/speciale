<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Bon;
use App\Models\Service;
use App\Models\Initiale;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreBonRequest;
use App\Http\Requests\UpdateBonRequest;
use App\Models\Activity;

class BonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $bons = Bon::with(['service', 'vehicules'])->paginate(10);
    $vehicules = Vehicule::all();
    $services = Service::all(); // N'oublie pas d'importer App\Models\Service si besoin
    Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'Bons de vehicules ',
                            'description' => 'L\'utilisateur a consulté la liste des bons de vehicules',
                        ]);
    return view('utilisateur.bons.index', compact('bons', 'vehicules', 'services')); }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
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
        $user = Auth::user();
        $bons = Bon::where('service_id', auth()->user()->service_id)->latest()->get();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de bon',
            'description' => "L'utilisateur est sur la page de creation d\'un bon de véhicule",
        ]);
        return view('utilisateur.bons.create', compact( 'vehicules', 'services','bons'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validatedData = $request->validate([
        'service_id' => 'required|exists:services,id',
        'libelle_bon' => 'required|string|max:255',
        'inco_bon' => 'required|string|max:255',
        'name_bon' => 'required|string|max:255',
        'serv_bon' => 'required|string|max:255',
        'date_bon' => 'required|date',
        'obs_bon' => 'nullable|string',
        'vehicules' => 'required|array|min:1',
        'vehicules.*' => 'required|exists:vehicules,id'
    ]);

    // Création du bon
    $bons = Bon::create([
        'service_id' => $validatedData['service_id'],
        'user_id' => Auth::id(),
        'libelle_bon' => $validatedData['libelle_bon'],
        'inco_bon' => $validatedData['inco_bon'],
        'name_bon' => $validatedData['name_bon'],
        'serv_bon' => $validatedData['serv_bon'],
        'date_bon' => $validatedData['date_bon'],
        'obs_bon' => $validatedData['obs_bon'] ?? null,
        'etat_bon' => 'en attente',
        // Le premier véhicule est marqué comme principal
        // 'vehicule_id' => $validatedData['vehicules'][0]['id']
    ]);

// Vérification de l'existence et que c'est un tableau
if (isset($validatedData['vehicules']) && is_array($validatedData['vehicules'])) {
    foreach ($validatedData['vehicules'] as $index => $vehiculeId) {
        // Pas besoin de vérifier ['id'] car c'est directement l'ID
        $bons->vehicules()->attach($vehiculeId, [
            'principal' => ($index === 0) // Premier véhicule = principal
        ]);
    }
} else {
    // Cas où aucun véhicule n'est sélectionné
    // Soit on ignore, soit on lance une exception selon votre besoin
    // throw new \Exception("Aucun véhicule sélectionné");
}
Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Création de bon',
    'description' => "L'utilisateur a créé un bon de véhicule : {$bons->libelle_bon} (ID: {$bons->id})",
]);
    return redirect()->route('utilisateur.bons.index')
        ->with('success', 'Bon créé avec succès.');
}


    /**
     * Display the specified resource.
     */
        public function show($id)
        {
            $bon = Bon::with(['vehicules.marques', 'vehicules.modeles'])->findOrFail($id);

            // Si tu as une relation historique ou autre, tu peux la charger ici :
            // ->with('historique.user')

            return view('utilisateur.bons.show', compact('bon'));
        }

    /**
     * Show the form for editing the specified resource.
     */
        public function edit($id)
        {
            $bon = Bon::with('service', 'vehicules')->findOrFail($id); // Chargement des relations
            $vehicules = Vehicule::all(); // Tous les véhicules pour la liste déroulante
            Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de bon',
            'description' => "L'utilisateur est sur la page de modification d\'un bon de véhicule",
        ]);
            return view('utilisateur.bons.edit', compact('bon', 'vehicules'));
        }

    /**
     * Update the specified resource in storage.
     */
        public function update(Request $request, $id)
        {
            $request->validate([
                'libelle_bon' => 'required|string|max:255',
                'vehicules' => 'required|array',
                'vehicules.*' => 'exists:vehicules,id',
                'inco_bon' => 'nullable|string|max:100',
                'name_bon' => 'nullable|string|max:255',
                'serv_bon' => 'nullable|string|max:255',
                'etat_bon' => 'required|in:en attente,reintegrer,validé,rejeté',
                'date_bon' => 'required|date',
                'obs_bon' => 'nullable|string',
            ]);

            $bon = Bon::findOrFail($id);
            $bon->update([
                'libelle_bon' => $request->libelle_bon,
                'inco_bon' => $request->inco_bon,
                'name_bon' => $request->name_bon,
                'serv_bon' => $request->serv_bon,
                'etat_bon' => $request->etat_bon,
                'date_bon' => $request->date_bon,
                'obs_bon' => $request->obs_bon,
                'service_id' => $request->service_id, // Champ caché
            ]);

            // Mise à jour de la relation avec les véhicules
            $bon->vehicules()->sync($request->vehicules);
                Activity::create([
                    'user_id' => auth()->id(),
                    'action' => 'Mise à jour de bon',
                    'description' => "L'utilisateur a mis à jour le bon ID : {$bon->id} (État: {$request->etat_bon})",
                ]);
            return redirect()->route('utilisateur.bons.index')->with('success', 'Bon mis à jour avec succès.');
        }


    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
{
    try {
        DB::beginTransaction();

        // Trouver le bon à supprimer
        $bon = Bon::findOrFail($id);



        // Supprimer les relations avec les véhicules (dans la table pivot)
        $bon->vehicules()->detach();

        // Supprimer le bon lui-même
        $bon->delete();

        DB::commit();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de bon',
            'description' => "L'utilisateur a supprimé le bon ID : {$bon->id}",
        ]);
        return redirect()->route('utilisateur.bons.index')
            ->with('success', 'Bon supprimé avec succès.');

    } catch (\Exception $e) {
        DB::rollBack();
        
        return redirect()->route('utilisateur.bons.index')
            ->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
    }
}

    public function print(Bon $bon)
{


    // Chargement des relations nécessaires
    $bon->load([
        'service',
        'user',
        'vehicules' => function ($query) {
            $query->orderBy('pivot_principal', 'DESC'); // Principal en premier
        }
    ]);
    $initiales = Initiale::first(); // ou ->latest()->first() si tu veux le plus récent
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Impression de bon',
            'description' => "L'utilisateur a imprimé le bon ID : {$bon->id}",
        ]);
    return view('utilisateur.bons.print', compact('bon','initiales'));
}

public function updateStatus(Bon $bon)
{
    try {
        

        // Mise à jour de l'état
        $bon->update(['etat_bon' => 'reintegrer']);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Réintégration de bon',
            'description' => "Le bon ID : {$bon->id} a été réintégré",
        ]);
        return back()->with('success', 'Le bon a été réintégré avec succès.');

    } catch (\Exception $e) {
        return back()->with('error', 'Erreur: ' . $e->getMessage());
    }
}
}
