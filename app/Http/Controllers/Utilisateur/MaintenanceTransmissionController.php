<?php

namespace App\Http\Controllers\Utilisateur;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceTransmission;
use App\Models\Transmission;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MaintenanceTransmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $maintenances = MaintenanceTransmission::with(['transmission', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation maintenances transmission',
            'description' => "L'utilisateur a consulté la liste des maintenances de transmission",
        ]);

        return view('utilisateur.maintenance_transmission.index', compact('maintenances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Générer le numéro automatique
        $lastMaintenance = MaintenanceTransmission::latest('id')->first();
        $nextNumber = $lastMaintenance ? (intval(substr($lastMaintenance->numero_maintenance, -5)) + 1) : 1;
        $numeroMaintenance = 'MAINT-TRANS-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        $transmissions = Transmission::orderBy('designation')->get();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création maintenance transmission',
            'description' => "L'utilisateur est sur la page de création d'une maintenance transmission",
        ]);

        return view('utilisateur.maintenance_transmission.create', compact('numeroMaintenance', 'transmissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_materiel' => 'required|in:stock,non_stock',
            'transmission_id' => 'required_if:type_materiel,stock|nullable|exists:transmissions,id',
            'materiel_non_stocke' => 'required_if:type_materiel,non_stock|nullable|string',
            'numero_maintenance' => 'required|unique:maintenance_transmissions,numero_maintenance',
            'probleme_signale' => 'required|string',
            'diagnostic' => 'nullable|string',
            'actions_effectuees' => 'nullable|string',
            'statut' => 'required|in:en_cours,repare,declasse',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'cout_total' => 'nullable|numeric|min:0',
            'technicien' => 'nullable|string|max:255',
            'observation' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $maintenance = new MaintenanceTransmission();
            $maintenance->transmission_id = $request->type_materiel === 'stock' ? $request->transmission_id : null;
            $maintenance->materiel_non_stocke = $request->type_materiel === 'non_stock' ? $request->materiel_non_stocke : null;
            $maintenance->numero_maintenance = $request->numero_maintenance;
            $maintenance->probleme_signale = $request->probleme_signale;
            $maintenance->diagnostic = $request->diagnostic;
            $maintenance->actions_effectuees = $request->actions_effectuees;
            $maintenance->statut = $request->statut;
            $maintenance->date_debut = $request->date_debut;
            $maintenance->date_fin = $request->date_fin;
            $maintenance->cout_total = $request->cout_total ?? 0;
            $maintenance->technicien = $request->technicien;
            $maintenance->observation = $request->observation;
            $maintenance->created_by = Auth::id();
            $maintenance->save();

            Activity::create([
                'user_id' => Auth::id(),
                'action' => 'Maintenance Transmission',
                'description' => 'Création de la maintenance ' . $maintenance->numero_maintenance,
            ]);

            DB::commit();

            return redirect()->route('utilisateur.maintenance-transmission.index')
                ->with('success', 'Maintenance créée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la création: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $maintenance = MaintenanceTransmission::with(['transmission', 'creator', 'updater'])
            ->findOrFail($id);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation maintenance transmission',
            'description' => "Consultation de la maintenance : {$maintenance->numero_maintenance}",
        ]);

        return view('utilisateur.maintenance_transmission.show', compact('maintenance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $maintenance = MaintenanceTransmission::findOrFail($id);
        $transmissions = Transmission::orderBy('designation')->get();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification maintenance transmission',
            'description' => "L'utilisateur est sur la page de modification d'une maintenance transmission",
        ]);

        return view('utilisateur.maintenance_transmission.edit', compact('maintenance', 'transmissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $maintenance = MaintenanceTransmission::findOrFail($id);

        $validated = $request->validate([
            'type_materiel' => 'required|in:stock,non_stock',
            'transmission_id' => 'required_if:type_materiel,stock|nullable|exists:transmissions,id',
            'materiel_non_stocke' => 'required_if:type_materiel,non_stock|nullable|string',
            'probleme_signale' => 'required|string',
            'diagnostic' => 'nullable|string',
            'actions_effectuees' => 'nullable|string',
            'statut' => 'required|in:en_cours,repare,declasse',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'cout_total' => 'nullable|numeric|min:0',
            'technicien' => 'nullable|string|max:255',
            'observation' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $maintenance->transmission_id = $request->type_materiel === 'stock' ? $request->transmission_id : null;
            $maintenance->materiel_non_stocke = $request->type_materiel === 'non_stock' ? $request->materiel_non_stocke : null;
            $maintenance->probleme_signale = $request->probleme_signale;
            $maintenance->diagnostic = $request->diagnostic;
            $maintenance->actions_effectuees = $request->actions_effectuees;
            $maintenance->statut = $request->statut;
            $maintenance->date_debut = $request->date_debut;
            $maintenance->date_fin = $request->date_fin;
            $maintenance->cout_total = $request->cout_total ?? 0;
            $maintenance->technicien = $request->technicien;
            $maintenance->observation = $request->observation;
            $maintenance->updated_by = Auth::id();
            $maintenance->save();

            Activity::create([
                'user_id' => Auth::id(),
                'action' => 'Maintenance Transmission',
                'description' => 'Modification de la maintenance ' . $maintenance->numero_maintenance,
            ]);

            DB::commit();

            return redirect()->route('utilisateur.maintenance-transmission.index')
                ->with('success', 'Maintenance mise à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update the status of the maintenance.
     */
    public function updateStatut(Request $request, $id)
    {
        $maintenance = MaintenanceTransmission::findOrFail($id);

        $validated = $request->validate([
            'statut' => 'required|in:en_cours,repare,declasse',
            'date_fin' => 'nullable|date',
        ]);

        $maintenance->statut = $request->statut;
        if ($request->statut !== 'en_cours' && $request->date_fin) {
            $maintenance->date_fin = $request->date_fin;
        }
        $maintenance->updated_by = Auth::id();
        $maintenance->save();

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'Changement statut maintenance transmission',
            'description' => "Statut de la maintenance {$maintenance->numero_maintenance} changé en : {$request->statut}",
        ]);

        return back()->with('success', 'Statut mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $maintenance = MaintenanceTransmission::findOrFail($id);
        $numero = $maintenance->numero_maintenance;

        $maintenance->delete();

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'Suppression maintenance transmission',
            'description' => "Maintenance supprimée : {$numero}",
        ]);

        return back()->with('error', 'Maintenance supprimée avec succès.');
    }
}
