<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Type;
use App\Models\Marque;
use App\Models\Modele;
use App\Models\Service;
use App\Models\Vehicule;
use App\Models\Conducteur;
use App\Models\Affectation;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RechercheVehiculeController extends Controller
{
    /**
     * Afficher la page de recherche avancée
     */
    public function index()
    {
        $types = Type::all();
        $marques = Marque::all();
        $modeles = Modele::all();
        $services = Service::all();
        $conducteurs = Conducteur::all();

        return view('utilisateur.parc-auto.recherche', compact(
            'types',
            'marques',
            'modeles',
            'services',
            'conducteurs'
        ));
    }

    /**
     * Effectuer la recherche avec tous les filtres
     */
    public function search(Request $request)
    {
        $query = Vehicule::with(['types', 'marques', 'modeles', 'services', 'maintenance', 'affectationActive']);

        // Filtres de base des véhicules
        if ($request->filled('numero_chassis')) {
            $query->where('numero_chassis', 'ilike', '%' . $request->numero_chassis . '%');
        }

        if ($request->filled('immatriculation')) {
            $query->where('immatriculation', 'ilike', '%' . $request->immatriculation . '%');
        }

        if ($request->filled('couleur')) {
            $query->where('couleur', 'ilike', '%' . $request->couleur . '%');
        }

        // Filtres pour états multiples (checkboxes)
        if ($request->has('etats') && is_array($request->etats) && count($request->etats) > 0) {
            $query->whereIn('etat', $request->etats);
        }

        if ($request->filled('provenance')) {
            $query->where('provenance', 'ilike', '%' . $request->provenance . '%');
        }

        // Filtres pour types multiples (checkboxes)
        if ($request->has('types') && is_array($request->types) && count($request->types) > 0) {
            $query->whereIn('type_id', $request->types);
        }

        // Filtres pour marques multiples (checkboxes)
        if ($request->has('marques') && is_array($request->marques) && count($request->marques) > 0) {
            $query->whereIn('marque_id', $request->marques);
        }

        // Filtres pour modèles multiples (checkboxes)
        if ($request->has('modeles') && is_array($request->modeles) && count($request->modeles) > 0) {
            $query->whereIn('modele_id', $request->modeles);
        }

        // Filtres pour services multiples (select multiple)
        if ($request->has('service_ids') && is_array($request->service_ids) && count($request->service_ids) > 0) {
            $query->whereIn('service_id', $request->service_ids);
        }

        // Intervalle de dates de manufacture
        if ($request->filled('date_manufacture_debut')) {
            $query->where('date_manufacture', '>=', $request->date_manufacture_debut);
        }

        if ($request->filled('date_manufacture_fin')) {
            $query->where('date_manufacture', '<=', $request->date_manufacture_fin);
        }

        // Intervalle de dates de création
        if ($request->filled('created_date_debut')) {
            $query->whereDate('created_at', '>=', $request->created_date_debut);
        }

        if ($request->filled('created_date_fin')) {
            $query->whereDate('created_at', '<=', $request->created_date_fin);
        }

        // Filtres par statut d'affectation (checkboxes multiples)
        if ($request->has('statut_affectations') && is_array($request->statut_affectations) && count($request->statut_affectations) > 0) {
            $hasAffecte = in_array('affecte', $request->statut_affectations);
            $hasNonAffecte = in_array('non_affecte', $request->statut_affectations);

            if ($hasAffecte && !$hasNonAffecte) {
                // Seulement affectés
                $query->whereHas('affectationActive');
            } elseif ($hasNonAffecte && !$hasAffecte) {
                // Seulement non affectés
                $query->whereDoesntHave('affectationActive');
            }
            // Si les deux sont cochés, on ne filtre pas
        }

        // Filtres par conducteurs multiples
        if ($request->has('conducteur_ids') && is_array($request->conducteur_ids) && count($request->conducteur_ids) > 0) {
            $query->whereHas('affectationActive', function ($q) use ($request) {
                $q->whereIn('conducteur_id', $request->conducteur_ids);
            });
        }

        // Intervalle de dates d'affectation
        if ($request->filled('affectation_date_debut')) {
            $query->whereHas('affectationActive', function ($q) use ($request) {
                $q->where('date_debut', '>=', $request->affectation_date_debut);
            });
        }

        if ($request->filled('affectation_date_fin')) {
            $query->whereHas('affectationActive', function ($q) use ($request) {
                $q->where('date_debut', '<=', $request->affectation_date_fin);
            });
        }

        // Filtres par statut de maintenance (checkboxes multiples)
        if ($request->has('statut_maintenances') && is_array($request->statut_maintenances) && count($request->statut_maintenances) > 0) {
            $hasAucune = in_array('aucune', $request->statut_maintenances);
            $statuts = array_diff($request->statut_maintenances, ['aucune']);

            if ($hasAucune && count($statuts) > 0) {
                // Véhicules sans maintenance OU avec maintenance dans les statuts sélectionnés
                $query->where(function($q) use ($statuts) {
                    $q->whereDoesntHave('maintenance')
                      ->orWhereHas('maintenance', function ($q2) use ($statuts) {
                          $q2->whereIn('statut', $statuts);
                      });
                });
            } elseif ($hasAucune) {
                // Seulement véhicules sans maintenance
                $query->whereDoesntHave('maintenance');
            } elseif (count($statuts) > 0) {
                // Seulement véhicules avec maintenance dans les statuts sélectionnés
                $query->whereHas('maintenance', function ($q) use ($statuts) {
                    $q->whereIn('statut', $statuts);
                });
            }
        }

        // Intervalle de dates de maintenance
        if ($request->filled('maintenance_date_debut')) {
            $query->whereHas('maintenance', function ($q) use ($request) {
                $q->where('date_debut', '>=', $request->maintenance_date_debut);
            });
        }

        if ($request->filled('maintenance_date_fin')) {
            $query->whereHas('maintenance', function ($q) use ($request) {
                $q->where('date_debut', '<=', $request->maintenance_date_fin);
            });
        }

        // Filtre par type de panne
        if ($request->filled('type_panne')) {
            $query->whereHas('maintenance', function ($q) use ($request) {
                $q->where('type_panne', 'ilike', '%' . $request->type_panne . '%');
            });
        }

        // Tri
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $vehicules = $query->paginate(20);

        $types = Type::all();
        $marques = Marque::all();
        $modeles = Modele::all();
        $services = Service::all();
        $conducteurs = Conducteur::all();

        // Sauvegarder les paramètres de recherche dans la session
        session(['recherche_vehicule' => $request->all()]);

        return view('utilisateur.parc-auto.recherche', compact(
            'vehicules',
            'types',
            'marques',
            'modeles',
            'services',
            'conducteurs'
        ));
    }

    /**
     * Exporter les résultats de recherche
     */
    public function export(Request $request)
    {
        $format = $request->input('export_format', 'excel');

        // Récupérer les paramètres de recherche
        $searchParams = session('recherche_vehicule', []);

        // Reconstruire la requête avec les mêmes filtres
        $query = Vehicule::with(['types', 'marques', 'modeles', 'services', 'maintenance', 'affectationActive.conducteur']);

        // Appliquer tous les filtres
        if (!empty($searchParams['numero_chassis'])) {
            $query->where('numero_chassis', 'ilike', '%' . $searchParams['numero_chassis'] . '%');
        }

        if (!empty($searchParams['immatriculation'])) {
            $query->where('immatriculation', 'ilike', '%' . $searchParams['immatriculation'] . '%');
        }

        if (!empty($searchParams['couleur'])) {
            $query->where('couleur', 'ilike', '%' . $searchParams['couleur'] . '%');
        }

        // États multiples
        if (isset($searchParams['etats']) && is_array($searchParams['etats']) && count($searchParams['etats']) > 0) {
            $query->whereIn('etat', $searchParams['etats']);
        }

        if (!empty($searchParams['provenance'])) {
            $query->where('provenance', 'ilike', '%' . $searchParams['provenance'] . '%');
        }

        // Types multiples
        if (isset($searchParams['types']) && is_array($searchParams['types']) && count($searchParams['types']) > 0) {
            $query->whereIn('type_id', $searchParams['types']);
        }

        // Marques multiples
        if (isset($searchParams['marques']) && is_array($searchParams['marques']) && count($searchParams['marques']) > 0) {
            $query->whereIn('marque_id', $searchParams['marques']);
        }

        // Modèles multiples
        if (isset($searchParams['modeles']) && is_array($searchParams['modeles']) && count($searchParams['modeles']) > 0) {
            $query->whereIn('modele_id', $searchParams['modeles']);
        }

        // Services multiples
        if (isset($searchParams['service_ids']) && is_array($searchParams['service_ids']) && count($searchParams['service_ids']) > 0) {
            $query->whereIn('service_id', $searchParams['service_ids']);
        }

        // Intervalles de dates
        if (!empty($searchParams['date_manufacture_debut'])) {
            $query->where('date_manufacture', '>=', $searchParams['date_manufacture_debut']);
        }

        if (!empty($searchParams['date_manufacture_fin'])) {
            $query->where('date_manufacture', '<=', $searchParams['date_manufacture_fin']);
        }

        if (!empty($searchParams['created_date_debut'])) {
            $query->whereDate('created_at', '>=', $searchParams['created_date_debut']);
        }

        if (!empty($searchParams['created_date_fin'])) {
            $query->whereDate('created_at', '<=', $searchParams['created_date_fin']);
        }

        // Statut d'affectation
        if (isset($searchParams['statut_affectations']) && is_array($searchParams['statut_affectations']) && count($searchParams['statut_affectations']) > 0) {
            $hasAffecte = in_array('affecte', $searchParams['statut_affectations']);
            $hasNonAffecte = in_array('non_affecte', $searchParams['statut_affectations']);

            if ($hasAffecte && !$hasNonAffecte) {
                $query->whereHas('affectationActive');
            } elseif ($hasNonAffecte && !$hasAffecte) {
                $query->whereDoesntHave('affectationActive');
            }
        }

        // Conducteurs multiples
        if (isset($searchParams['conducteur_ids']) && is_array($searchParams['conducteur_ids']) && count($searchParams['conducteur_ids']) > 0) {
            $query->whereHas('affectationActive', function ($q) use ($searchParams) {
                $q->whereIn('conducteur_id', $searchParams['conducteur_ids']);
            });
        }

        // Intervalles d'affectation
        if (!empty($searchParams['affectation_date_debut'])) {
            $query->whereHas('affectationActive', function ($q) use ($searchParams) {
                $q->where('date_debut', '>=', $searchParams['affectation_date_debut']);
            });
        }

        if (!empty($searchParams['affectation_date_fin'])) {
            $query->whereHas('affectationActive', function ($q) use ($searchParams) {
                $q->where('date_debut', '<=', $searchParams['affectation_date_fin']);
            });
        }

        // Statut de maintenance
        if (isset($searchParams['statut_maintenances']) && is_array($searchParams['statut_maintenances']) && count($searchParams['statut_maintenances']) > 0) {
            $hasAucune = in_array('aucune', $searchParams['statut_maintenances']);
            $statuts = array_diff($searchParams['statut_maintenances'], ['aucune']);

            if ($hasAucune && count($statuts) > 0) {
                $query->where(function($q) use ($statuts) {
                    $q->whereDoesntHave('maintenance')
                      ->orWhereHas('maintenance', function ($q2) use ($statuts) {
                          $q2->whereIn('statut', $statuts);
                      });
                });
            } elseif ($hasAucune) {
                $query->whereDoesntHave('maintenance');
            } elseif (count($statuts) > 0) {
                $query->whereHas('maintenance', function ($q) use ($statuts) {
                    $q->whereIn('statut', $statuts);
                });
            }
        }

        // Intervalles de maintenance
        if (!empty($searchParams['maintenance_date_debut'])) {
            $query->whereHas('maintenance', function ($q) use ($searchParams) {
                $q->where('date_debut', '>=', $searchParams['maintenance_date_debut']);
            });
        }

        if (!empty($searchParams['maintenance_date_fin'])) {
            $query->whereHas('maintenance', function ($q) use ($searchParams) {
                $q->where('date_debut', '<=', $searchParams['maintenance_date_fin']);
            });
        }

        if (!empty($searchParams['type_panne'])) {
            $query->whereHas('maintenance', function ($q) use ($searchParams) {
                $q->where('type_panne', 'ilike', '%' . $searchParams['type_panne'] . '%');
            });
        }

        $vehicules = $query->get();

        switch ($format) {
            case 'pdf':
                return $this->exportPdf($vehicules);
            case 'excel':
                return $this->exportExcel($vehicules);
            case 'txt':
                return $this->exportTxt($vehicules);
            default:
                return redirect()->back()->with('error', 'Format d\'export non supporté');
        }
    }

    /**
     * Export en PDF
     */
    private function exportPdf($vehicules)
    {
        $pdf = Pdf::loadView('utilisateur.parc-auto.export-pdf', compact('vehicules'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('parc-auto-recherche-' . date('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Export en Excel
     */
    private function exportExcel($vehicules)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // En-têtes
        $headers = [
            'N° Chassis',
            'Immatriculation',
            'Type',
            'Marque',
            'Modèle',
            'Couleur',
            'État',
            'Date Fabrication',
            'Provenance',
            'Service',
            'Statut Affectation',
            'Conducteur',
            'Date Affectation',
            'Maintenances'
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }

        // Données
        $row = 2;
        foreach ($vehicules as $vehicule) {
            $affectation = $vehicule->affectationActive->first();
            $conducteur = $affectation ? $affectation->conducteur->nom . ' ' . $affectation->conducteur->prenom : 'Non affecté';
            $dateAffectation = $affectation ? $affectation->date_debut : '-';
            $maintenances = $vehicule->maintenance->count();

            $sheet->setCellValue('A' . $row, $vehicule->numero_chassis);
            $sheet->setCellValue('B' . $row, $vehicule->immatriculation);
            $sheet->setCellValue('C' . $row, $vehicule->types->libelle ?? '-');
            $sheet->setCellValue('D' . $row, $vehicule->marques->libelle ?? '-');
            $sheet->setCellValue('E' . $row, $vehicule->modeles->libelle ?? '-');
            $sheet->setCellValue('F' . $row, $vehicule->couleur);
            $sheet->setCellValue('G' . $row, $vehicule->etat);
            $sheet->setCellValue('H' . $row, $vehicule->date_manufacture);
            $sheet->setCellValue('I' . $row, $vehicule->provenance ?? '-');
            $sheet->setCellValue('J' . $row, $vehicule->services->nom ?? '-');
            $sheet->setCellValue('K' . $row, $affectation ? 'Affecté' : 'Non affecté');
            $sheet->setCellValue('L' . $row, $conducteur);
            $sheet->setCellValue('M' . $row, $dateAffectation);
            $sheet->setCellValue('N' . $row, $maintenances);

            $row++;
        }

        // Auto-size columns
        foreach (range('A', 'N') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'parc-auto-recherche-' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Export en TXT
     */
    private function exportTxt($vehicules)
    {
        $content = "RAPPORT DE RECHERCHE PARC AUTOMOBILE\n";
        $content .= "Date: " . date('d/m/Y H:i:s') . "\n";
        $content .= str_repeat("=", 100) . "\n\n";

        foreach ($vehicules as $vehicule) {
            $affectation = $vehicule->affectationActive->first();
            $conducteur = $affectation ? $affectation->conducteur->nom . ' ' . $affectation->conducteur->prenom : 'Non affecté';

            $content .= "N° Chassis: " . $vehicule->numero_chassis . "\n";
            $content .= "Immatriculation: " . $vehicule->immatriculation . "\n";
            $content .= "Type: " . ($vehicule->types->libelle ?? '-') . "\n";
            $content .= "Marque: " . ($vehicule->marques->libelle ?? '-') . "\n";
            $content .= "Modèle: " . ($vehicule->modeles->libelle ?? '-') . "\n";
            $content .= "Couleur: " . $vehicule->couleur . "\n";
            $content .= "État: " . $vehicule->etat . "\n";
            $content .= "Date Fabrication: " . $vehicule->date_manufacture . "\n";
            $content .= "Provenance: " . ($vehicule->provenance ?? '-') . "\n";
            $content .= "Service: " . ($vehicule->services->nom ?? '-') . "\n";
            $content .= "Statut: " . ($affectation ? 'Affecté' : 'Non affecté') . "\n";
            $content .= "Conducteur: " . $conducteur . "\n";
            $content .= "Nombre de maintenances: " . $vehicule->maintenance->count() . "\n";
            $content .= str_repeat("-", 100) . "\n\n";
        }

        $filename = 'parc-auto-recherche-' . date('Y-m-d_H-i-s') . '.txt';

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
