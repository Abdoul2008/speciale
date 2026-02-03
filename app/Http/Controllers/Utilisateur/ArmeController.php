<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Arme;
use App\Models\Service;
use App\Models\TypeArme;
use App\Models\Categorie;
use App\Models\Marquearme;
use Illuminate\Support\Facades\Storage;
use App\Models\Calibre;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreArmeRequest;
use App\Http\Requests\UpdateArmeRequest;
use App\Models\Activity;
use App\Models\AffectArm;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use App\Traits\ExportableTrait;

class ArmeController extends Controller
{
    use ExportableTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $armesAffectees = AffectArm::pluck('arme_id')->toArray();

        $query = Arme::whereNotIn('id', $armesAffectees);

        // Filtrer par recherche
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('numero_serie', 'ilike', '%' . $search . '%')
                  ->orWhere('couleur', 'ilike', '%' . $search . '%')
                  ->orWhere('etat', 'ilike', '%' . $search . '%');
            });
        }

        $armes = $query->get();
        $categories = Categorie::all();
        $marquearmes = Marquearme::all();
        $typearmes = TypeArme::all();
        $calibrearmes = Calibre::all();
        $services = Service::all();
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Formulaire de Listing de l\'arme',
            'description'=> "L'utilisateur est sur le Formulaire de Liste des armes",
        ]);
        return view('utilisateur.armes.index', compact('armes','categories','marquearmes', 'typearmes','calibrearmes', 'services'));
    }

    /**
     * Exporte les armes en Excel ou TXT
     */
    public function export(Request $request)
    {
        $armesAffectees = AffectArm::pluck('arme_id')->toArray();
        $query = Arme::whereNotIn('id', $armesAffectees);

        // Appliquer le filtre si présent
        if ($request->has('search') && $request->get('search') != '') {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('numero_serie', 'ilike', '%' . $search . '%')
                  ->orWhere('couleur', 'ilike', '%' . $search . '%')
                  ->orWhere('etat', 'ilike', '%' . $search . '%');
            });
        }

        $armes = $query->get();
        $format = $request->input('format', 'excel');
        $filename = 'armes_' . date('Y-m-d_H-i-s');
        $headers = ['numero_serie', 'couleur', 'etat'];

        if ($format === 'txt') {
            return $this->exportToTxt($armes, $filename, $headers);
        } else {
            return $this->exportToExcel($armes, $filename, $headers);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $armesAffectees = AffectArm::pluck('arme_id')->toArray(); // Récupère les armes déjà affectées

        $armes = Arme::where('created_by', auth()->id())
            ->whereNotIn('id', $armesAffectees) // Exclure les armes déjà affectées
            ->with(['categories', 'marquearmes', 'typearmes', 'calibres'])
            ->orderBy('created_at', 'desc')
            ->get();
        $categories = Categorie::all();
        $marquearmes = Marquearme::all();
        $typearmes = TypeArme::all();
        $calibrearmes = Calibre::all();
        $user = Auth::user();
        $services = $user->services;
            // Trace l'activité
        Activity::create([
            'user_id'    => auth()->id(),
            'action'     => 'Formulaire de creation de l\'arme',
            'description'=> "L'utilisateur est sur le Formulaire de creation de d\'une arme",
        ]);
        return view('utilisateur.armes.create',  compact('categories','marquearmes', 'typearmes','armes','calibrearmes', 'services'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArmeRequest $request)
    {
     // Validation des données du formulaire
        $validated = $request->validate([
            'numero_serie'  => 'required|string|max:255',
            'date_creation' => ['required', 'date'],
            'etat'          => ['required', 'string', 'max:255'],
            'service_id'    => ['nullable', 'exists:services,id'],
            'categorie_id'  => ['nullable', 'exists:categories,id'],
            'marquearme_id' => ['nullable', 'exists:marquearmes,id'],
            'typearme_id'   => ['nullable', 'exists:typearmes,id'],
            'calibre_id'=> ['nullable', 'exists:calibres,id'],
            'couleur'       => ['nullable', 'string', 'max:255'],
            'provenance'    => ['nullable', 'string', 'max:255'],
            'observation'   => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

         // Gestion de l'upload de la photo si elle est présente
    if ($request->hasFile('photo')) {
        $originalName = $request->file('photo')->getClientOriginalName();
        $photoPath = $request->file('photo')->storeAs('photos', $originalName, 'public');
        $validated['photo'] = $photoPath;  // Ajoute le chemin du fichier dans les données validées
    }
     // Ajoute l'utilisateur connecté
        $validated['created_by'] = auth()->id();
    // Création du véhicule avec les données validées et la photo, si présente
    $arme= Arme::create($validated);
    // 5️⃣ Historisation / log d’activité
    Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Création arme',
        'description'=> "L'utilisateur a enregistré une arme (N° série : {$arme->numero_serie})",
    ]);
    // Redirection avec un message de succès
    return redirect()->route('utilisateur.armes.create')->with('success', 'Arme enregistré avec succès');

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $arme = Arme::find($id);
        $categories = Categorie::all();
        $typearmes = TypeArme::all();
        $marquearmes = Marquearme::all();
        $calibrearmes = Calibre::all();
        $user = Auth::user();
        $services = $user->services;
           Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Consultation arme',
        'description'=> "L'utilisateur a consulté l'arme N° série : {$arme->numero_serie}",
    ]);
        return view('utilisateur.armes.show', compact('arme','categories','marquearmes', 'typearmes','calibrearmes', 'services'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Arme $arme)
    {
        $categories = Categorie::all();
        $typearmes = TypeArme::all();
        $marquearmes = Marquearme::all();
        $calibrearmes = Calibre::all();
        $user = Auth::user();
        $services = $user->services;
          Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Édition arme',
        'description'=> "L'utilisateur a ouvert le formulaire d'édition de l'arme N° série : {$arme->numero_serie}",
    ]);
        return view('utilisateur.armes.edit', compact('arme','categories','marquearmes', 'typearmes','calibrearmes', 'services'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArmeRequest $request, $id)
    {
            $arme = Arme::findOrFail($id);

    // Vérifie si une nouvelle photo est envoyée
    if ($request->hasFile('photo')) {
        // Supprime l'ancienne photo si elle existe
        if ($arme->photo && Storage::disk('public')->exists($arme->photo)) {
            Storage::disk('public')->delete($arme->photo);
        }

        // Enregistre la nouvelle photo
        $originalName = $request->file('photo')->getClientOriginalName();
        $photoPath = $request->file('photo')->storeAs('photos', $originalName, 'public');

        $arme->photo = $photoPath; // Mets à jour le champ photo
    }
         $arme->update([
        'numero_serie'     => $request->numero_serie,
        'date_creation'    => $request->date_creation,
        'service_id'       => $request->service_id,
        'categorie_id'     => $request->categorie_id,
        'marquearme_id'    => $request->marquearme_id,
        'typearme_id'      => $request->typearme_id,
        'calibre_id'      => $request->calibre_id,
        'couleur'          => $request->couleur,
        'provenance'       => $request->provenance,
        'etat'             => $request->etat,
        'observation'      => $request->observation,
        'photo'            => $arme->photo, // Assure que la photo soit aussi mise à jour
    ]);
            $validated = $request->validated();
            $validated['updated_by'] = auth()->id();
            $arme->update($validated);

    Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Mise à jour arme',
        'description'=> "L'utilisateur a mis à jour l'arme N° série : {$arme->numero_serie}",
    ]);
    return to_route('utilisateur.armes.index')->with('success', 'Arme mis à jour avec succès');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Arme $arme)
    {
        $arme = Arme::findOrFail($arme);
        $numeroSerie = $arme->numero_serie;
         $arme->delete();

    Activity::create([
        'user_id'    => auth()->id(),
        'action'     => 'Suppression arme',
        'description'=> "L'utilisateur a supprimé l'arme N° série : {$numeroSerie}",
    ]);

        return back()->with('error', 'Arme supprimer avec succès');
    }

    public function showImportForm()
    {
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Import d\'armes',
            'description' => "L'utilisateur est sur la page d'import des armes",
        ]);
        return view('utilisateur.armes.import', compact('services'));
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
                    $categorie_id = null;
                    $marquearme_id = null;
                    $typearme_id = null;
                    $calibre_id = null;

                    // Trouver la catégorie
                    if (!empty($row[1])) {
                        $categorie = Categorie::where('nomCategorie', trim($row[1]))->first();
                        if ($categorie) {
                            $categorie_id = $categorie->id;
                        }
                    }

                    // Trouver la marque
                    if (!empty($row[2])) {
                        $marque = Marquearme::where('nomMarquearme', trim($row[2]))->first();
                        if ($marque) {
                            $marquearme_id = $marque->id;
                        }
                    }

                    // Trouver le type
                    if (!empty($row[3])) {
                        $type = TypeArme::where('nomTypearme', trim($row[3]))->first();
                        if ($type) {
                            $typearme_id = $type->id;
                        }
                    }

                    // Trouver le calibre
                    if (!empty($row[4])) {
                        $calibre = Calibre::where('nomCalibrearme', trim($row[4]))->first();
                        if ($calibre) {
                            $calibre_id = $calibre->id;
                        }
                    }

                    Arme::create([
                        'numero_serie' => trim($row[0] ?? ''),
                        'categorie_id' => $categorie_id,
                        'marquearme_id' => $marquearme_id,
                        'typearme_id' => $typearme_id,
                        'calibre_id' => $calibre_id,
                        'etat' => trim($row[5] ?? 'BON'),
                        'couleur' => trim($row[6] ?? ''),
                        'provenance' => trim($row[7] ?? ''),
                        'date_creation' => trim($row[8] ?? date('Y-m-d')),
                        'observation' => trim($row[9] ?? ''),
                        'service_id' => $service_id,
                        'created_by' => auth()->id(),
                    ]);

                    $count++;
                } catch (\Exception $e) {
                    $errors[] = "Ligne " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            Storage::delete($chemin);

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'Import d\'armes',
                'description' => "L'utilisateur a importé {$count} arme(s)",
            ]);

            if (count($errors) > 0) {
                return back()->with('success', "Import terminé: {$count} arme(s) créée(s)")
                    ->withErrors($errors);
            }

            return back()->with('success', "Import terminé: {$count} arme(s) créée(s) avec succès");
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'import: ' . $e->getMessage());
        }
    }

    private function parseExcel($fichier)
    {
        $donnees = [];
        $spreadsheet = IOFactory::load($fichier);
        $worksheet = $spreadsheet->getActiveSheet();

        $rows = $worksheet->toArray(null, true, true, false);

        foreach ($rows as $index => $rowData) {
            if ($index === 0) continue;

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
        $worksheet->setCellValue('A1', 'Numéro Série');
        $worksheet->setCellValue('B1', 'Catégorie');
        $worksheet->setCellValue('C1', 'Marque');
        $worksheet->setCellValue('D1', 'Type Arme');
        $worksheet->setCellValue('E1', 'Calibre');
        $worksheet->setCellValue('F1', 'État');
        $worksheet->setCellValue('G1', 'Couleur');
        $worksheet->setCellValue('H1', 'Provenance');
        $worksheet->setCellValue('I1', 'Date Création');
        $worksheet->setCellValue('J1', 'Observation');

        // Sample data
        $worksheet->setCellValue('A2', 'ARM001');
        $worksheet->setCellValue('B2', 'Pistolet');
        $worksheet->setCellValue('C2', 'Glock');
        $worksheet->setCellValue('D2', 'Automatique');
        $worksheet->setCellValue('E2', '9mm');
        $worksheet->setCellValue('F2', 'BON');
        $worksheet->setCellValue('G2', 'Noir');
        $worksheet->setCellValue('H2', 'Stock');
        $worksheet->setCellValue('I2', date('Y-m-d'));
        $worksheet->setCellValue('J2', 'En bon état');

        // Auto-size columns
        foreach (range('A', 'J') as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }

        $temp_file = tempnam(sys_get_temp_dir(), 'armes_template_');
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save($temp_file);

        return response()->download($temp_file, 'Modele_Armes.xlsx')->deleteFileAfterSend(true);
    }
}
