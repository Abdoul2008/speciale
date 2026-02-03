<?php

namespace App\Http\Controllers\Utilisateur;


use App\Models\Service;
use App\Models\Conducteur;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Vehicule;
use App\Http\Requests\StoreConducteurRequest;
use App\Http\Requests\UpdateConducteurRequest;
use App\Models\Activity;
use App\Models\Grade;
use App\Models\Permi;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use App\Traits\ExportableTrait;

class ConducteurController extends Controller
{
    use ExportableTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $conducteurs = Conducteur::query();

        // Filtrer par recherche
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $conducteurs->where(function ($q) use ($search) {
                $q->where('nom_conduc', 'ilike', '%' . $search . '%')
                  ->orWhere('prenom_conduc', 'ilike', '%' . $search . '%')
                  ->orWhere('inco_conduc', 'ilike', '%' . $search . '%');
            });
        }

        $conducteurs = $conducteurs->get();
        $grades = Grade::all();
        $permis = Permi::all();
        $services = Service::all();
        Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'Conducteur de vehicules ',
                            'description' => 'L\'utilisateur a consulté la liste des conducteurs de vehicules',
                        ]);
        return view('utilisateur.conducteurs.index', compact('grades','permis','conducteurs', 'services'));
    }

    /**
     * Exporte les conducteurs en Excel ou TXT
     */
    public function export(Request $request)
    {
        $conducteurs = Conducteur::query();

        // Appliquer le filtre si présent
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $conducteurs->where(function ($q) use ($search) {
                $q->where('nom_conduc', 'ilike', '%' . $search . '%')
                  ->orWhere('prenom_conduc', 'ilike', '%' . $search . '%')
                  ->orWhere('inco_conduc', 'ilike', '%' . $search . '%');
            });
        }

        $conducteurs = $conducteurs->get();
        $format = $request->input('format', 'excel');
        $filename = 'conducteurs_' . date('Y-m-d_H-i-s');
        $headers = ['nom_conduc', 'prenom_conduc', 'inco_conduc'];

        if ($format === 'txt') {
            return $this->exportToTxt($conducteurs, $filename, $headers);
        } else {
            return $this->exportToExcel($conducteurs, $filename, $headers);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $grades = Grade::all();
        $permis = Permi::all();
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de conducteur',
            'description' => "L'utilisateur est sur la page de creation d\'un conducteur",
        ]);
        return view('utilisateur.conducteurs.create', compact('grades','permis', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(StoreConducteurRequest $request)
{
    // Validation des données du formulaire
    $validated = $request->validate([
        'inco_conduc'   => ['required', 'string', 'max:255'],
        'nom_conduc'  => ['required', 'string', 'max:255'],
        'prenom_conduc' => ['required', 'string'],
        'grade_id'             => ['nullable', 'exists:grades,id'],
        'service_id'       => ['nullable', 'exists:services,id'],
        'permi_id'        => ['nullable', 'exists:permis,id'],
        'observe_conduc'      => ['nullable', 'string'],
        'autre'       => ['nullable', 'string', 'max:255'],

    ]);

    // Création du véhicule avec les données validées et la photo, si présente
    Conducteur::create($validated);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création de conducteur',
            'description' => "L'utilisateur a enregistré le conducteur : {$validated['nom_conduc']} {$validated['prenom_conduc']}",
        ]);
    // Redirection avec un message de succès
    return redirect()->route('utilisateur.conducteurs.create')->with('success', 'conducteurs enregistré avec succès');
}




    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $conducteur = Conducteur::find($id);
        $grades = Grade::all();
        $services = Service::all();
        $permis = Permi::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation de conducteur',
            'description' => "L'utilisateur a consulté le conducteur ID : {$conducteur->id}",
        ]);
        return view('utilisateur.conducteurs.show', compact('permis','grades', 'conducteur', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conducteur $conducteur)
    {
        $grades = Grade::all();
        $services = Service::all();
        $permis = Permi::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de conducteur',
            'description' => "L'utilisateur est sur la page de modification d\'un conducteur",
        ]);
        return view('utilisateur.conducteurs.edit', compact('grades', 'permis', 'conducteur', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateConducteurRequest $request, $id)
{
    $conducteur = Conducteur::findOrFail($id);



    // Mets à jour les autres champs
    $conducteur->update([
        'inco_conduc'   => $request->inco_conduc,
        'nom_conduc'  => $request->nom_conduc,
        'service_id'       => $request->service_id,
        'grade_id'        => $request->grade_id,
        'prenom_conduc'          => $request->prenom_conduc,
        'permi_id'       => $request->permi_id,
        'observe_conduc' => $request->observe_conduc,
        'autre'      => $request->autre,
        'autre2'             => $request->autre2,
    ]);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de conducteur',
            'description' => "L'utilisateur a modifié le conducteur ID : {$conducteur->id} - Nom : {$request->nom_conduc} {$request->prenom_conduc}",
        ]);
    return to_route('utilisateur.conducteurs.index')->with('success', 'conducteur mis à jour avec succès');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conducteur $conducteur)
    {
        $conducteur->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de conducteur',
            'description' => "L'utilisateur a supprimé le conducteur ID : {$conducteur->id} - Nom : {$conducteur->nom_conduc} {$conducteur->prenom_conduc}",
        ]);
        return back()->with('error', 'conducteur supprimer avec succès');
    }

    public function showImportForm()
    {
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Import de conducteurs',
            'description' => "L'utilisateur est sur la page d'import des conducteurs",
        ]);
        return view('utilisateur.conducteurs.import', compact('services'));
    }

    public function importStore(Request $request)
    {
        $request->validate([
            'fichier' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:10000'],
            'type_fichier' => ['required', 'in:excel,csv,txt'],
            'service_id' => ['required', 'exists:services,id'],
        ]);

        try {
            $fichier = $request->file('fichier');
            $chemin = $fichier->store('imports', 'local');
            $chemin_complet = storage_path('app/' . $chemin);

            $donnees = match($request->type_fichier) {
                'excel' => $this->parseExcel($chemin_complet),
                'csv' => $this->parseCsv($chemin_complet),
                'txt' => $this->parseTxt($chemin_complet),
            };

            $count = 0;
            $errors = [];
            $service_id = $request->service_id;

            foreach ($donnees as $index => $row) {
                try {
                    $grade_id = null;
                    $permi_id = null;

                    // Trouver le grade
                    if (!empty($row[3])) {
                        $grade = Grade::where('libelleGrade', trim($row[3]))->first();
                        if ($grade) {
                            $grade_id = $grade->id;
                        }
                    }

                    // Trouver le permis
                    if (!empty($row[4])) {
                        $permi = Permi::where('nomPermi', trim($row[4]))->first();
                        if ($permi) {
                            $permi_id = $permi->id;
                        }
                    }

                    Conducteur::create([
                        'inco_conduc' => trim($row[0] ?? ''),
                        'nom_conduc' => trim($row[1] ?? ''),
                        'prenom_conduc' => trim($row[2] ?? ''),
                        'grade_id' => $grade_id,
                        'permi_id' => $permi_id,
                        'service_id' => $service_id,
                        'observe_conduc' => trim($row[5] ?? ''),
                        'autre' => trim($row[6] ?? ''),
                    ]);

                    $count++;
                } catch (\Exception $e) {
                    $errors[] = "Ligne " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            Storage::delete($chemin);

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'Import de conducteurs',
                'description' => "L'utilisateur a importé {$count} conducteur(s)",
            ]);

            if (count($errors) > 0) {
                return back()->with('success', "Import terminé: {$count} conducteur(s) créé(s)")
                    ->withErrors($errors);
            }

            return back()->with('success', "Import terminé: {$count} conducteur(s) créé(s) avec succès");
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'import: ' . $e->getMessage());
        }
    }

    private function parseExcel($fichier)
    {
        $donnees = [];
        $spreadsheet = IOFactory::load($fichier);
        $worksheet = $spreadsheet->getActiveSheet();

        // Retourne les lignes sous forme de tableau numérique (0 = colonne A)
        $rows = $worksheet->toArray(null, true, true, false);

        foreach ($rows as $index => $rowData) {
            // Ignorer l'entête (ligne 0)
            if ($index === 0) {
                continue;
            }

            // Normaliser les valeurs
            $rowData = array_map(function ($v) {
                return is_null($v) ? '' : trim((string) $v);
            }, $rowData);

            if (!empty($rowData[0])) {
                $donnees[] = $rowData;
            }
        }

        return $donnees;
    }

    private function parseCsv($fichier)
    {
        $donnees = [];
        $handle = fopen($fichier, 'r');

        // Skip header
        fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            if (!empty($row[0])) {
                $donnees[] = $row;
            }
        }

        fclose($handle);
        return $donnees;
    }

    private function parseTxt($fichier)
    {
        $donnees = [];
        $handle = fopen($fichier, 'r');

        // Skip header
        fgets($handle);

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if (!empty($line)) {
                // Essayer les différents séparateurs
                $row = str_getcsv($line, "\t");
                if (count($row) < 2) {
                    $row = str_getcsv($line, "|");
                }
                if (count($row) < 2) {
                    $row = str_getcsv($line, ",");
                }

                if (!empty($row[0])) {
                    $donnees[] = $row;
                }
            }
        }

        fclose($handle);
        return $donnees;
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();

        // Headers
        $worksheet->setCellValue('A1', 'N° Inco conducteur');
        $worksheet->setCellValue('B1', 'Nom');
        $worksheet->setCellValue('C1', 'Prénom');
        $worksheet->setCellValue('D1', 'Grade');
        $worksheet->setCellValue('E1', 'Permis');
        $worksheet->setCellValue('F1', 'Observation');
        $worksheet->setCellValue('G1', 'Autre');

        // Sample data
        $worksheet->setCellValue('A2', 'INCO001');
        $worksheet->setCellValue('B2', 'Dupont');
        $worksheet->setCellValue('C2', 'Jean');
        $worksheet->setCellValue('D2', 'Caporal');
        $worksheet->setCellValue('E2', 'Permis B');
        $worksheet->setCellValue('F2', 'En bonne condition');
        $worksheet->setCellValue('G2', '');

        // Auto-size columns
        foreach (range('A', 'G') as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Save to temp file
        $writer = \PhpOffice\PhpSpreadsheet\Writer\Xlsx::class;
        $temp_file = tempnam(sys_get_temp_dir(), 'conducteurs_template_');
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($temp_file);

        return response()->download($temp_file, 'Modele_Conducteurs.xlsx')->deleteFileAfterSend(true);
    }


}
