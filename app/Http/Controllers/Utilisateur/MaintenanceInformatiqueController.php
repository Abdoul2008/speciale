<?php

namespace App\Http\Controllers\Utilisateur;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceInformatique;
use App\Models\PieceMaintenanceInfo;
use App\Models\Informatique;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class MaintenanceInformatiqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $maintenances = MaintenanceInformatique::with(['informatique', 'pieces', 'creator'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('utilisateur.maintenance_informatique.index', compact('maintenances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Générer le numéro automatique
        $lastMaintenance = MaintenanceInformatique::latest('id')->first();
        $nextNumber = $lastMaintenance ? (intval(substr($lastMaintenance->numero_maintenance, -5)) + 1) : 1;
        $numeroMaintenance = 'MAINT-INFO-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        $informatiques = Informatique::orderBy('designation')->get();

        return view('utilisateur.maintenance_informatique.create', compact('numeroMaintenance', 'informatiques'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_materiel' => 'required|in:stock,non_stock',
            'informatique_id' => 'required_if:type_materiel,stock|nullable|exists:informatiques,id',
            'materiel_non_stocke' => 'required_if:type_materiel,non_stock|nullable|string',
            'numero_maintenance' => 'required|unique:maintenance_informatiques,numero_maintenance',
            'probleme_signale' => 'required|string',
            'diagnostic' => 'nullable|string',
            'actions_effectuees' => 'nullable|string',
            'statut' => 'required|in:en_cours,repare,declasse',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'technicien' => 'nullable|string|max:255',
            'observation' => 'nullable|string',
            'pieces' => 'nullable|array',
            'pieces.*.designation_piece' => 'required_with:pieces|string',
            'pieces.*.reference' => 'nullable|string',
            'pieces.*.quantite' => 'required_with:pieces|integer|min:1',
            'pieces.*.prix_unitaire' => 'required_with:pieces|numeric|min:0',
            'pieces.*.fournisseur' => 'nullable|string',
            'pieces.*.observation' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Créer la maintenance
            $maintenance = new MaintenanceInformatique();
            $maintenance->informatique_id = $request->type_materiel === 'stock' ? $request->informatique_id : null;
            $maintenance->materiel_non_stocke = $request->type_materiel === 'non_stock' ? $request->materiel_non_stocke : null;
            $maintenance->numero_maintenance = $request->numero_maintenance;
            $maintenance->probleme_signale = $request->probleme_signale;
            $maintenance->diagnostic = $request->diagnostic;
            $maintenance->actions_effectuees = $request->actions_effectuees;
            $maintenance->statut = $request->statut;
            $maintenance->date_debut = $request->date_debut;
            $maintenance->date_fin = $request->date_fin;
            $maintenance->technicien = $request->technicien;
            $maintenance->observation = $request->observation;
            $maintenance->created_by = Auth::id();
            $maintenance->cout_total = 0;
            $maintenance->save();

            // Ajouter les pièces si présentes
            $coutTotal = 0;
            if ($request->has('pieces') && is_array($request->pieces)) {
                foreach ($request->pieces as $pieceData) {
                    $prixTotal = $pieceData['quantite'] * $pieceData['prix_unitaire'];
                    $coutTotal += $prixTotal;

                    $piece = new PieceMaintenanceInfo();
                    $piece->maintenance_informatique_id = $maintenance->id;
                    $piece->designation_piece = $pieceData['designation_piece'];
                    $piece->reference = $pieceData['reference'] ?? null;
                    $piece->quantite = $pieceData['quantite'];
                    $piece->prix_unitaire = $pieceData['prix_unitaire'];
                    $piece->prix_total = $prixTotal;
                    $piece->fournisseur = $pieceData['fournisseur'] ?? null;
                    $piece->observation = $pieceData['observation'] ?? null;
                    $piece->save();
                }
            }

            // Mettre à jour le coût total
            $maintenance->cout_total = $coutTotal;
            $maintenance->save();

            // Enregistrer l'activité
            Activity::create([
                'user_id' => Auth::id(),
                'action' => 'Maintenance Informatique',
                'description' => 'Création de la maintenance ' . $maintenance->numero_maintenance,
            ]);

            DB::commit();

            return redirect()->route('utilisateur.maintenance-informatique.index')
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
        $maintenance = MaintenanceInformatique::with(['informatique', 'pieces', 'creator', 'updater'])
            ->findOrFail($id);

        return view('utilisateur.maintenance_informatique.show', compact('maintenance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $maintenance = MaintenanceInformatique::with('pieces')->findOrFail($id);
        $informatiques = Informatique::orderBy('designation')->get();

        return view('utilisateur.maintenance_informatique.edit', compact('maintenance', 'informatiques'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $maintenance = MaintenanceInformatique::findOrFail($id);

        $validated = $request->validate([
            'type_materiel' => 'required|in:stock,non_stock',
            'informatique_id' => 'required_if:type_materiel,stock|nullable|exists:informatiques,id',
            'materiel_non_stocke' => 'required_if:type_materiel,non_stock|nullable|string',
            'probleme_signale' => 'required|string',
            'diagnostic' => 'nullable|string',
            'actions_effectuees' => 'nullable|string',
            'statut' => 'required|in:en_cours,repare,declasse',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'technicien' => 'nullable|string|max:255',
            'observation' => 'nullable|string',
            'pieces' => 'nullable|array',
            'pieces.*.designation_piece' => 'required_with:pieces|string',
            'pieces.*.reference' => 'nullable|string',
            'pieces.*.quantite' => 'required_with:pieces|integer|min:1',
            'pieces.*.prix_unitaire' => 'required_with:pieces|numeric|min:0',
            'pieces.*.fournisseur' => 'nullable|string',
            'pieces.*.observation' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Mettre à jour la maintenance
            $maintenance->informatique_id = $request->type_materiel === 'stock' ? $request->informatique_id : null;
            $maintenance->materiel_non_stocke = $request->type_materiel === 'non_stock' ? $request->materiel_non_stocke : null;
            $maintenance->probleme_signale = $request->probleme_signale;
            $maintenance->diagnostic = $request->diagnostic;
            $maintenance->actions_effectuees = $request->actions_effectuees;
            $maintenance->statut = $request->statut;
            $maintenance->date_debut = $request->date_debut;
            $maintenance->date_fin = $request->date_fin;
            $maintenance->technicien = $request->technicien;
            $maintenance->observation = $request->observation;
            $maintenance->updated_by = Auth::id();
            $maintenance->save();

            // Supprimer les anciennes pièces et ajouter les nouvelles
            $maintenance->pieces()->delete();

            $coutTotal = 0;
            if ($request->has('pieces') && is_array($request->pieces)) {
                foreach ($request->pieces as $pieceData) {
                    $prixTotal = $pieceData['quantite'] * $pieceData['prix_unitaire'];
                    $coutTotal += $prixTotal;

                    $piece = new PieceMaintenanceInfo();
                    $piece->maintenance_informatique_id = $maintenance->id;
                    $piece->designation_piece = $pieceData['designation_piece'];
                    $piece->reference = $pieceData['reference'] ?? null;
                    $piece->quantite = $pieceData['quantite'];
                    $piece->prix_unitaire = $pieceData['prix_unitaire'];
                    $piece->prix_total = $prixTotal;
                    $piece->fournisseur = $pieceData['fournisseur'] ?? null;
                    $piece->observation = $pieceData['observation'] ?? null;
                    $piece->save();
                }
            }

            // Mettre à jour le coût total
            $maintenance->cout_total = $coutTotal;
            $maintenance->save();

            // Enregistrer l'activité
            Activity::create([
                'user_id' => Auth::id(),
                'action' => 'Maintenance Informatique',
                'description' => 'Modification de la maintenance ' . $maintenance->numero_maintenance,
            ]);

            DB::commit();

            return redirect()->route('utilisateur.maintenance-informatique.index')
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
        $maintenance = MaintenanceInformatique::findOrFail($id);

        $validated = $request->validate([
            'statut' => 'required|in:en_cours,repare,declasse',
        ]);

        $maintenance->statut = $request->statut;

        // Si le statut est "repare" ou "declasse", mettre la date de fin à aujourd'hui si elle n'est pas définie
        if (in_array($request->statut, ['repare', 'declasse']) && !$maintenance->date_fin) {
            $maintenance->date_fin = now()->format('Y-m-d');
        }

        $maintenance->updated_by = Auth::id();
        $maintenance->save();

        // Enregistrer l'activité
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'Maintenance Informatique',
            'description' => 'Changement de statut de la maintenance ' . $maintenance->numero_maintenance . ' à ' . $request->statut,
        ]);

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $maintenance = MaintenanceInformatique::findOrFail($id);
        $numero = $maintenance->numero_maintenance;

        // Enregistrer l'activité avant suppression
        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'Maintenance Informatique',
            'description' => 'Suppression de la maintenance ' . $numero,
        ]);

        $maintenance->delete();

        return redirect()->route('utilisateur.maintenance-informatique.index')
            ->with('success', 'Maintenance supprimée avec succès.');
    }
}
