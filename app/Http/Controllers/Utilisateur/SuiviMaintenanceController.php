<?php

namespace App\Http\Controllers\utilisateur;

use App\Models\SuiviMaintenance;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSuiviMaintenanceRequest;
use App\Http\Requests\UpdateSuiviMaintenanceRequest;
use App\Models\Maintenance;

class SuiviMaintenanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $maintenance = Maintenance::all();
         $engin = SuiviMaintenance::all();
        return view('utilisateur.vehicules.index', compact('maintenance','engin',));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
            // Validation des champs
    $request->validate([
        'suivie' => 'required|in:réparé,non réparé',
        'date_reparation' => 'required|date',
        'cout_reparation' => 'required|numeric|min:0',
        'piece_echangee' => 'nullable|string|max:255',
        'observation' => 'nullable|string',
    ]);

    // Création ou mise à jour du suivi
    $suivie = SuiviMaintenance::updateOrCreate(
        ['maintenance_id' => $id], // clé unique pour éviter les doublons si besoin
        [
            'suivie' => $request->suivie,
            'date_reparation' => $request->date_reparation,
            'cout_reparation' => $request->cout_reparation,
            'piece_echangee' => $request->piece_echangee,
            'observation' => $request->observation,
        ]
    );

    return redirect()->back()->with('success', 'Suite enregistrée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuiviMaintenance $suiviMaintenance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuiviMaintenance $suiviMaintenance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSuiviMaintenanceRequest $request, SuiviMaintenance $suiviMaintenance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuiviMaintenance $suiviMaintenance)
    {
        //
    }
}
