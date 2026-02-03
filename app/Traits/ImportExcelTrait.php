<?php

namespace App\Traits;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Activity;

trait ImportExcelTrait
{
    /**
     * Afficher le formulaire d'importation
     */
    public function showImportForm()
    {
        $modelName = $this->getModelName();

        Activity::create([
            'user_id' => auth()->id(),
            'action' => "Accès au formulaire d'importation {$modelName}",
            'description' => "L'utilisateur a accédé au formulaire d'importation de {$modelName}.",
        ]);

        return view($this->getImportViewPath(), [
            'modelName' => $modelName,
            'fields' => $this->getImportFields()
        ]);
    }

    /**
     * Télécharger le template Excel
     */
    public function downloadTemplate()
    {
        $fields = $this->getImportFields();
        $modelName = $this->getModelName();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // En-têtes
        $col = 'A';
        foreach ($fields as $field) {
            $sheet->setCellValue($col . '1', $field['label']);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        // Ajouter des exemples sur la ligne 2
        $col = 'A';
        foreach ($fields as $field) {
            if (isset($field['example'])) {
                $sheet->setCellValue($col . '2', $field['example']);
            }
            $col++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'template_' . strtolower($modelName) . '_' . date('Y-m-d') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($tempFile);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => "Téléchargement template {$modelName}",
            'description' => "L'utilisateur a téléchargé le template d'importation pour {$modelName}.",
        ]);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Importer les données depuis Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            $file = $request->file('file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            // Retirer la ligne d'en-tête
            $headers = array_shift($rows);

            // Retirer les lignes vides
            $rows = array_filter($rows, function($row) {
                return !empty(array_filter($row));
            });

            $fields = $this->getImportFields();
            $imported = 0;
            $errors = [];
            $modelClass = $this->getModelClass();

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2; // +2 car ligne 1 = header, index commence à 0

                // Construire les données à importer
                $data = [];
                foreach ($fields as $colIndex => $field) {
                    $value = $row[$colIndex] ?? null;

                    // Nettoyage des valeurs
                    if (is_string($value)) {
                        $value = trim($value);
                    }

                    $data[$field['column']] = $value;
                }

                // Validation
                $validator = Validator::make($data, $this->getImportRules());

                if ($validator->fails()) {
                    $errors[] = "Ligne {$rowNumber}: " . implode(', ', $validator->errors()->all());
                    continue;
                }

                // Vérifier les doublons si spécifié
                if (method_exists($this, 'checkDuplicate')) {
                    if ($this->checkDuplicate($data)) {
                        $errors[] = "Ligne {$rowNumber}: Enregistrement déjà existant.";
                        continue;
                    }
                }

                // Créer l'enregistrement
                try {
                    $modelClass::create($data);
                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Ligne {$rowNumber}: Erreur lors de la création - " . $e->getMessage();
                }
            }

            $modelName = $this->getModelName();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => "Importation {$modelName}",
                'description' => "L'utilisateur a importé {$imported} enregistrement(s) de {$modelName}. Erreurs: " . count($errors),
            ]);

            $message = "{$imported} enregistrement(s) importé(s) avec succès.";

            if (count($errors) > 0) {
                $message .= " " . count($errors) . " erreur(s) détectée(s).";
                return redirect()->back()->with('success', $message)->with('errors', $errors);
            }

            return redirect()->route($this->getIndexRoute())->with('success', $message);

        } catch (\Exception $e) {
            Activity::create([
                'user_id' => auth()->id(),
                'action' => "Erreur importation {$this->getModelName()}",
                'description' => "Erreur lors de l'importation: " . $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Erreur lors de l\'importation: ' . $e->getMessage());
        }
    }

    /**
     * Méthodes abstraites à implémenter dans chaque contrôleur
     */
    abstract protected function getModelName(): string;
    abstract protected function getModelClass(): string;
    abstract protected function getImportFields(): array;
    abstract protected function getImportRules(): array;
    abstract protected function getIndexRoute(): string;

    /**
     * Chemin de la vue d'importation (peut être surchargé)
     */
    protected function getImportViewPath(): string
    {
        return 'admin.import.form';
    }
}
