<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Arme;
use App\Models\Activity;
use App\Models\MaintenanceArme;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaintenanceArmeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $maintenances = MaintenanceArme::with(['arme', 'createdBy'])->orderBy('created_at', 'desc')->get();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation maintenance armes',
            'description' => 'L\'utilisateur a consulté la liste des maintenances d\'armes',
        ]);

        return view('utilisateur.maintenance-armes.index', compact('maintenances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $armes = Arme::all();

        // Générer automatiquement le numéro de maintenance
        $numeroMaintenance = $this->genererNumeroMaintenance();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création maintenance arme',
            'description' => 'L\'utilisateur est sur la page de création d\'une maintenance d\'arme',
        ]);

        return view('utilisateur.maintenance-armes.create', compact('armes', 'numeroMaintenance'));
    }

    /**
     * Générer automatiquement le numéro de maintenance
     */
    private function genererNumeroMaintenance()
    {
        $annee = date('Y');
        $mois = date('m');

        // Compter le nombre de maintenances ce mois-ci
        $count = MaintenanceArme::whereYear('created_at', $annee)
                                 ->whereMonth('created_at', $mois)
                                 ->count();

        $numero = str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        return "MAINT-ARM-{$annee}{$mois}-{$numero}";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'arme_id' => ['nullable', 'exists:armes,id'],
            'numero_serie_arme' => ['nullable', 'string', 'max:255'],
            'numero_maintenance' => ['required', 'string', 'max:255', 'unique:maintenance_armes,numero_maintenance'],
            'probleme_signale' => ['required', 'string'],
            'diagnostic' => ['nullable', 'string'],
            'actions_effectuees' => ['nullable', 'string'],
            'statut' => ['required', 'in:en_attente,en_cours,terminee,annulee'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'cout_total' => ['nullable', 'numeric', 'min:0'],
            'technicien' => ['nullable', 'string', 'max:255'],
            'observation' => ['nullable', 'string'],
            'piece_jointe' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'], // 5MB max
        ]);

        // Régénérer le numéro de maintenance pour éviter les doublons
        $validated['numero_maintenance'] = $this->genererNumeroMaintenance();

        // Gestion de l'upload du fichier (optionnel)
        if ($request->hasFile('piece_jointe')) {
            $file = $request->file('piece_jointe');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('maintenances/armes', $filename, 'public');
            $validated['piece_jointe'] = $path;
        }

        // Ajouter l'utilisateur qui crée
        $validated['created_by'] = Auth::id();
        $validated['cout_total'] = $validated['cout_total'] ?? 0;

        $maintenance = MaintenanceArme::create($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création maintenance arme',
            'description' => "L'utilisateur a créé une maintenance d'arme N° {$maintenance->numero_maintenance}",
        ]);

        return redirect()->route('utilisateur.maintenance-armes.index')
            ->with('success', 'Maintenance d\'arme enregistrée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $maintenance = MaintenanceArme::with(['arme', 'createdBy', 'updatedBy'])->findOrFail($id);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation maintenance arme',
            'description' => "L'utilisateur a consulté la maintenance d'arme N° {$maintenance->numero_maintenance}",
        ]);

        return view('utilisateur.maintenance-armes.show', compact('maintenance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $maintenance = MaintenanceArme::findOrFail($id);
        $armes = Arme::all();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification maintenance arme',
            'description' => "L'utilisateur est sur la page de modification de la maintenance N° {$maintenance->numero_maintenance}",
        ]);

        return view('utilisateur.maintenance-armes.edit', compact('maintenance', 'armes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $maintenance = MaintenanceArme::findOrFail($id);

        $validated = $request->validate([
            'arme_id' => ['nullable', 'exists:armes,id'],
            'numero_serie_arme' => ['nullable', 'string', 'max:255'],
            'numero_maintenance' => ['required', 'string', 'max:255', 'unique:maintenance_armes,numero_maintenance,' . $id],
            'probleme_signale' => ['required', 'string'],
            'diagnostic' => ['nullable', 'string'],
            'actions_effectuees' => ['nullable', 'string'],
            'statut' => ['required', 'in:en_attente,en_cours,terminee,annulee'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'cout_total' => ['nullable', 'numeric', 'min:0'],
            'technicien' => ['nullable', 'string', 'max:255'],
            'observation' => ['nullable', 'string'],
            'piece_jointe' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ]);

        // Gestion de l'upload du nouveau fichier (optionnel)
        if ($request->hasFile('piece_jointe')) {
            // Supprimer l'ancien fichier si existe
            if ($maintenance->piece_jointe && Storage::disk('public')->exists($maintenance->piece_jointe)) {
                Storage::disk('public')->delete($maintenance->piece_jointe);
            }

            $file = $request->file('piece_jointe');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('maintenances/armes', $filename, 'public');
            $validated['piece_jointe'] = $path;
        }

        // Ajouter l'utilisateur qui modifie
        $validated['updated_by'] = Auth::id();
        $validated['cout_total'] = $validated['cout_total'] ?? 0;

        $maintenance->update($validated);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour maintenance arme',
            'description' => "L'utilisateur a modifié la maintenance d'arme N° {$maintenance->numero_maintenance}",
        ]);

        return redirect()->route('utilisateur.maintenance-armes.index')
            ->with('success', 'Maintenance d\'arme mise à jour avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $maintenance = MaintenanceArme::findOrFail($id);
        $numero = $maintenance->numero_maintenance;

        // Supprimer le fichier si existe
        if ($maintenance->piece_jointe && Storage::disk('public')->exists($maintenance->piece_jointe)) {
            Storage::disk('public')->delete($maintenance->piece_jointe);
        }

        $maintenance->delete();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression maintenance arme',
            'description' => "L'utilisateur a supprimé la maintenance d'arme N° {$numero}",
        ]);

        return back()->with('error', 'Maintenance d\'arme supprimée avec succès');
    }
}
