<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Type;
use App\Models\Marque;
use App\Models\Modele;
use App\Models\Service;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\StoreVehiculeRequest;
use App\Http\Requests\UpdateVehiculeRequest;
use App\Models\Activity;
use App\Traits\ExportableTrait;

class VehiculeController extends Controller
{
    use ExportableTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $vehicules = Vehicule::where('is_affecte', false)
    ->whereDoesntHave('affectationActive')
    ->where(function ($query) {
        $query->whereDoesntHave('bons')
              ->orWhereHas('bons', function ($q) {
                  $q->where('etat_bon', 'reintegrer');
              });
    });

        // Filtre par recherche
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $vehicules->where(function ($q) use ($search) {
                $q->where('numero_chassis', 'ilike', '%' . $search . '%')
                  ->orWhere('immatriculation', 'ilike', '%' . $search . '%')
                  ->orWhere('couleur', 'ilike', '%' . $search . '%')
                  ->orWhere('etat', 'ilike', '%' . $search . '%');
            });
        }

        $vehicules = $vehicules->get();
        $types = Type::all();
        $modeles = Modele::all();
        $marques = Marque::all();
        $services = Service::all();
        Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'Liste vehicules ',
                            'description' => 'L\'utilisateur a consulté la liste des vehicules',
                        ]);
        return view('utilisateur.vehicules.index', compact('vehicules','types','modeles', 'marques', 'services'));
    }

    /**
     * Exporte les véhicules en Excel ou TXT
     */
    public function export(Request $request)
    {
        $vehicules = Vehicule::where('is_affecte', false)
            ->whereDoesntHave('affectationActive')
            ->where(function ($query) {
                $query->whereDoesntHave('bons')
                      ->orWhereHas('bons', function ($q) {
                          $q->where('etat_bon', 'reintegrer');
                      });
            });

        // Appliquer le filtre si présent
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $vehicules->where(function ($q) use ($search) {
                $q->where('numero_chassis', 'ilike', '%' . $search . '%')
                  ->orWhere('immatriculation', 'ilike', '%' . $search . '%')
                  ->orWhere('couleur', 'ilike', '%' . $search . '%')
                  ->orWhere('etat', 'ilike', '%' . $search . '%');
            });
        }

        $vehicules = $vehicules->get();
        $format = $request->input('format', 'excel');
        $filename = 'vehicules_' . date('Y-m-d_H-i-s');
        $headers = ['numero_chassis', 'immatriculation', 'couleur', 'etat', 'date_manufacture'];

        if ($format === 'txt') {
            return $this->exportToTxt($vehicules, $filename, $headers);
        } else {
            return $this->exportToExcel($vehicules, $filename, $headers);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $types = Type::all();
        $modeles = Modele::all();
        $marques = Marque::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de vehicule',
            'description' => "L'utilisateur est sur la page de creation d\'un vehicule",
        ]);
        return view('utilisateur.vehicules.create', compact('types','modeles', 'marques', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreVehiculeRequest $request)
{
    // Validation des données du formulaire
    $validated = $request->validate([
        'numero_chassis'   => ['required', 'string', 'max:255'],
        'immatriculation'  => ['nullable', 'string', 'max:255'],
        'date_manufacture' => ['required', 'date'],
        'etat'             => ['required', 'string', 'max:255'],
        'service_id'       => ['nullable', 'exists:services,id'],
        'modele_id'        => ['nullable', 'exists:modeles,id'],
        'marque_id'        => ['nullable', 'exists:marques,id'],
        'type_id'          => ['nullable', 'exists:types,id'],
        'couleur'          => ['nullable', 'string', 'max:255'],
        'provenance'       => ['nullable', 'string', 'max:255'],
        'observation'      => ['nullable', 'string'],
        'photo'            => ['nullable', 'image', 'max:2048'], // max = 2 Mo
    ]);

    // Gestion de l'upload de la photo si elle est présente
    if ($request->hasFile('photo')) {
        $originalName = $request->file('photo')->getClientOriginalName();
        $photoPath = $request->file('photo')->storeAs('photos', $originalName, 'public');
        $validated['photo'] = $photoPath;  // Ajoute le chemin du fichier dans les données validées
    }

    // Création du véhicule avec les données validées et la photo, si présente
    Vehicule::create($validated);
Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Création de véhicule',
    'description' => "L'utilisateur a enregistré un véhicule : Châssis = {$validated['numero_chassis']}, Immatriculation = {$validated['immatriculation']}",
]);
    // Redirection avec un message de succès
    return redirect()->route('utilisateur.vehicules.create')->with('success', 'Véhicule enregistré avec succès');
}




    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $vehicule = Vehicule::find($id);
        $types = Type::all();
        $modeles = Modele::all();
        $marques = Marque::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation de véhicule',
            'description' => "L'utilisateur a consulté le véhicule ID : {$vehicule->id}",
        ]);
        return view('utilisateur.vehicules.show', compact('vehicule', 'types','modeles', 'marques', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vehicule $vehicule)
    {
        $types = Type::all();
        $modeles = Modele::all();
        $marques = Marque::all();
        $user = Auth::user();
        $services = $user->services;
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de vehicule',
            'description' => "L'utilisateur est sur la page de modification d\'un vehicule",
        ]);
        return view('utilisateur.vehicules.edit', compact('vehicule', 'types','modeles', 'marques', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateVehiculeRequest $request, $id)
{
    $vehicule = Vehicule::findOrFail($id);

    // Vérifie si une nouvelle photo est envoyée
    if ($request->hasFile('photo')) {
        // Supprime l'ancienne photo si elle existe
        if ($vehicule->photo && Storage::disk('public')->exists($vehicule->photo)) {
            Storage::disk('public')->delete($vehicule->photo);
        }

        // Enregistre la nouvelle photo
        $originalName = $request->file('photo')->getClientOriginalName();
        $photoPath = $request->file('photo')->storeAs('photos', $originalName, 'public');

        $vehicule->photo = $photoPath; // Mets à jour le champ photo
    }

    // Mets à jour les autres champs
    $vehicule->update([
        'numero_chassis'   => $request->numero_chassis,
        'immatriculation'  => $request->immatriculation,
        'service_id'       => $request->service_id,
        'marque_id'        => $request->marque_id,
        'modele_id'        => $request->modele_id,
        'type_id'          => $request->type_id,
        'couleur'          => $request->couleur,
        'provenance'       => $request->provenance,
        'etat'             => $request->etat,
        'date_manufacture' => $request->date_manufacture,
        'observation'      => $request->observation,
        'photo'            => $vehicule->photo, // Assure que la photo soit aussi mise à jour
    ]);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de véhicule',
            'description' => "L'utilisateur a modifié le véhicule ID : {$vehicule->id} (Immatriculation : {$vehicule->immatriculation})",
        ]);
    return to_route('utilisateur.vehicules.index')->with('success', 'Véhicule mis à jour avec succès');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vehicule $vehicule)
    {
        $vehicule->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de véhicule',
            'description' => "L'utilisateur a supprimé le véhicule ID : {$vehicule->id} (Immatriculation : {$vehicule->immatriculation})",
        ]);
        return back()->with('error', 'Vehicule supprimer avec succès');
    }

    /**
     * Afficher le formulaire d'import
     */
    public function showImportForm()
    {
        $services = Service::all();
        return view('utilisateur.vehicules.import', compact('services'));
    }

    /**
     * Traiter l'import de fichiers
     */
    public function importStore(Request $request)
    {
        $request->validate([
            'fichier' => 'required|file|mimes:xlsx,xls,csv,txt',
            'type_fichier' => 'required|in:excel,csv,txt',
            'service_id' => 'required|exists:services,id',
        ]);

        $service = Service::find($request->service_id);
        $fichier = $request->file('fichier');
        $type = $request->type_fichier;

        try {
            if ($type === 'excel') {
                $donnees = $this->parseExcel($fichier);
            } elseif ($type === 'csv') {
                $donnees = $this->parseCsv($fichier);
            } else {
                $donnees = $this->parseTxt($fichier);
            }

            $compteur = 0;
            $erreurs = [];

            foreach ($donnees as $index => $ligne) {
                try {
                    $marque = Marque::firstOrCreate(['nomM' => $ligne['marque']]);
                    $modele = Modele::firstOrCreate(['nomMod' => $ligne['modele']]);
                    $type = Type::firstOrCreate(['nomT' => $ligne['type']]);

                    Vehicule::create([
                        'numero_chassis' => $ligne['numero_chassis'],
                        'immatriculation' => $ligne['immatriculation'],
                        'marque_id' => $marque->id,
                        'modele_id' => $modele->id,
                        'type_id' => $type->id,
                        'date_manufacture' => $ligne['date_manufacture'],
                        'etat' => $ligne['etat'],
                        'couleur' => $ligne['couleur'] ?? null,
                        'provenance' => $ligne['provenance'] ?? null,
                        'observation' => $ligne['observation'] ?? null,
                        'service_id' => $service->id,
                        'is_affecte' => false,
                    ]);

                    $compteur++;
                } catch (\Exception $e) {
                    $erreurs[] = "Ligne " . ($index + 1) . ": " . $e->getMessage();
                }
            }

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'Import véhicules',
                'description' => "L'utilisateur a importé {$compteur} véhicule(s)",
            ]);

            return redirect()->route('utilisateur.vehicules.create')
                ->with('success', "{$compteur} véhicule(s) importé(s) avec succès.")
                ->withErrors($erreurs);

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'import: ' . $e->getMessage());
        }
    }

    /**
     * Parser un fichier Excel
     */
    private function parseExcel($fichier)
    {
        $donnees = [];
        $chemin = $fichier->store('temp');

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(storage_path('app/' . $chemin));
            $worksheet = $spreadsheet->getActiveSheet();

            $rows = $worksheet->toArray(null, true, true, false);

            foreach ($rows as $index => $rowData) {
                // Ignorer l'entête
                if ($index === 0) continue;

                // Normaliser
                $rowData = array_map(function ($v) { return is_null($v) ? '' : trim((string)$v); }, $rowData);

                if (!empty($rowData[0])) { // Vérifier que la première colonne n'est pas vide
                    $donnees[] = [
                        'numero_chassis' => $rowData[0] ?? '',
                        'immatriculation' => $rowData[1] ?? '',
                        'marque' => $rowData[2] ?? 'Sans marque',
                        'modele' => $rowData[3] ?? 'Sans modèle',
                        'type' => $rowData[4] ?? 'Autre',
                        'date_manufacture' => $rowData[5] ?? date('Y-m-d'),
                        'etat' => $rowData[6] ?? 'BON',
                        'couleur' => $rowData[7] ?? null,
                        'provenance' => $rowData[8] ?? null,
                        'observation' => $rowData[9] ?? null,
                    ];
                }
            }

            Storage::delete($chemin);
        } catch (\Exception $e) {
            throw new \Exception('Erreur de lecture du fichier Excel: ' . $e->getMessage());
        }

        return $donnees;
    }

    /**
     * Parser un fichier CSV
     */
    private function parseCsv($fichier)
    {
        $donnees = [];
        $chemin = $fichier->store('temp');
        $handle = fopen(storage_path('app/' . $chemin), 'r');

        $index = 0;
        while (($row = fgetcsv($handle)) !== FALSE) {
            if ($index === 0) { // Ignorer le header
                $index++;
                continue;
            }

            if (!empty($row[0])) {
                $donnees[] = [
                    'numero_chassis' => $row[0] ?? '',
                    'immatriculation' => $row[1] ?? '',
                    'marque' => $row[2] ?? 'Sans marque',
                    'modele' => $row[3] ?? 'Sans modèle',
                    'type' => $row[4] ?? 'Autre',
                    'date_manufacture' => $row[5] ?? date('Y-m-d'),
                    'etat' => $row[6] ?? 'BON',
                    'couleur' => $row[7] ?? null,
                    'provenance' => $row[8] ?? null,
                    'observation' => $row[9] ?? null,
                ];
            }
        }

        fclose($handle);
        Storage::delete($chemin);

        return $donnees;
    }

    /**
     * Parser un fichier TXT (délimiteur: tabulateur ou pipe)
     */
    private function parseTxt($fichier)
    {
        $donnees = [];
        $chemin = $fichier->store('temp');
        $contenu = file(storage_path('app/' . $chemin));

        $index = 0;
        foreach ($contenu as $ligne) {
            $ligne = trim($ligne);
            if (empty($ligne) || $index === 0) {
                $index++;
                continue;
            }

            // Essayer le tabulateur d'abord, puis le pipe
            $colonnes = explode("\t", $ligne);
            if (count($colonnes) < 2) {
                $colonnes = explode("|", $ligne);
            }
            if (count($colonnes) < 2) {
                $colonnes = explode(",", $ligne);
            }

            if (!empty($colonnes[0])) {
                $donnees[] = [
                    'numero_chassis' => trim($colonnes[0] ?? ''),
                    'immatriculation' => trim($colonnes[1] ?? ''),
                    'marque' => trim($colonnes[2] ?? 'Sans marque'),
                    'modele' => trim($colonnes[3] ?? 'Sans modèle'),
                    'type' => trim($colonnes[4] ?? 'Autre'),
                    'date_manufacture' => trim($colonnes[5] ?? date('Y-m-d')),
                    'etat' => trim($colonnes[6] ?? 'BON'),
                    'couleur' => trim($colonnes[7] ?? null),
                    'provenance' => trim($colonnes[8] ?? null),
                    'observation' => trim($colonnes[9] ?? null),
                ];
            }
        }

        Storage::delete($chemin);

        return $donnees;
    }

    /**
     * Télécharger un modèle d'import
     */
    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Headers
        $headers = [
            'Numéro Châssis',
            'Immatriculation',
            'Marque',
            'Modèle',
            'Type',
            'Date Manufacture (YYYY-MM-DD)',
            'État (BON/MOYEN/MAUVAI)',
            'Couleur',
            'Provenance',
            'Observation'
        ];

        foreach ($headers as $index => $header) {
            $sheet->setCellValue(chr(65 + $index) . '1', $header);
        }

        // Exemple de données
        $exemple = [
            'ABC123456789',
            'ABC-2024-001',
            'Toyota',
            'Corolla',
            'Berline',
            date('Y-m-d'),
            'BON',
            'Noir',
            'Achat direct',
            'En bon état'
        ];

        foreach ($exemple as $index => $value) {
            $sheet->setCellValue(chr(65 + $index) . '2', $value);
        }

        // Ajuster les largeurs
        foreach (range('A', 'J') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Créer le fichier
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $filename = 'modele_import_vehicules_' . date('Y-m-d') . '.xlsx';

        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return response($content)
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->header('Content-Disposition', "attachment; filename=\"$filename\"");
    }
}

