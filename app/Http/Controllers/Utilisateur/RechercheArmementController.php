<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\Arme;
use App\Models\Munition;
use App\Models\Chargeur;
use App\Models\Accessoire;
use App\Models\Materielspecifique;
use App\Models\Affectarme;
use App\Models\EtatbesoinArmema;
use App\Models\BonArmema;
use App\Models\Service;
use App\Models\TypeArme;
use App\Models\Categorie;
use App\Models\Marquearme;
use App\Models\Calibre;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class RechercheArmementController extends Controller
{
    /**
     * Afficher la page de recherche avancée pour le parc armement
     */
    public function index()
    {
        $categories = Categorie::all();
        $marquearmes = Marquearme::all();
        $typearmes = TypeArme::all();
        $calibres = Calibre::all();
        $services = Service::all();
        $grades = Grade::all();
        $utilisateurs = User::all();

        return view('utilisateur.parc-armement.recherche', compact(
            'categories',
            'marquearmes',
            'typearmes',
            'calibres',
            'services',
            'grades',
            'utilisateurs'
        ));
    }

    /**
     * Effectuer la recherche avec tous les filtres
     */
    public function search(Request $request)
    {
        $typeEntite = $request->input('type_entite', 'armes');

        // Selon le type d'entité, on construit la requête appropriée
        $resultats = collect();

        switch ($typeEntite) {
            case 'armes':
                $resultats = $this->searchArmes($request);
                break;
            case 'munitions':
                $resultats = $this->searchMunitions($request);
                break;
            case 'chargeurs':
                $resultats = $this->searchChargeurs($request);
                break;
            case 'accessoires':
                $resultats = $this->searchAccessoires($request);
                break;
            case 'materiel_specifique':
                $resultats = $this->searchMaterielSpecifique($request);
                break;
            case 'affectations':
                $resultats = $this->searchAffectations($request);
                break;
            case 'etat_besoins':
                $resultats = $this->searchEtatBesoins($request);
                break;
            case 'bons':
                $resultats = $this->searchBons($request);
                break;
        }

        // Sauvegarder les paramètres de recherche en session
        session(['recherche_armement_params' => $request->all()]);
        session(['recherche_armement_type' => $typeEntite]);

        // Récupérer les données pour les filtres
        $categories = Categorie::all();
        $marquearmes = Marquearme::all();
        $typearmes = TypeArme::all();
        $calibres = Calibre::all();
        $services = Service::all();
        $grades = Grade::all();
        $utilisateurs = User::all();

        return view('utilisateur.parc-armement.recherche', compact(
            'resultats',
            'typeEntite',
            'categories',
            'marquearmes',
            'typearmes',
            'calibres',
            'services',
            'grades',
            'utilisateurs'
        ));
    }

    /**
     * Recherche spécifique pour les armes
     */
    private function searchArmes($request)
    {
        $query = Arme::with(['categories', 'marquearmes', 'typearmes', 'calibres', 'services']);

        if ($request->filled('numero_serie')) {
            $query->where('numero_serie', 'ilike', '%' . $request->numero_serie . '%');
        }

        if ($request->filled('couleur')) {
            $query->where('couleur', 'ilike', '%' . $request->couleur . '%');
        }

        if ($request->filled('provenance')) {
            $query->where('provenance', 'ilike', '%' . $request->provenance . '%');
        }

        if ($request->has('etats') && is_array($request->etats) && count($request->etats) > 0) {
            $query->whereIn('etat', $request->etats);
        }

        if ($request->has('categories') && is_array($request->categories) && count($request->categories) > 0) {
            $query->whereIn('categorie_id', $request->categories);
        }

        if ($request->has('marques') && is_array($request->marques) && count($request->marques) > 0) {
            $query->whereIn('marquearme_id', $request->marques);
        }

        if ($request->has('types') && is_array($request->types) && count($request->types) > 0) {
            $query->whereIn('typearme_id', $request->types);
        }

        if ($request->has('calibres') && is_array($request->calibres) && count($request->calibres) > 0) {
            $query->whereIn('calibre_id', $request->calibres);
        }

        if ($request->has('service_ids') && is_array($request->service_ids) && count($request->service_ids) > 0) {
            $query->whereIn('service_id', $request->service_ids);
        }

        if ($request->filled('date_creation_debut')) {
            $query->where('date_creation', '>=', $request->date_creation_debut);
        }

        if ($request->filled('date_creation_fin')) {
            $query->where('date_creation', '<=', $request->date_creation_fin);
        }

        if ($request->filled('created_date_debut')) {
            $query->whereDate('created_at', '>=', $request->created_date_debut);
        }

        if ($request->filled('created_date_fin')) {
            $query->whereDate('created_at', '<=', $request->created_date_fin);
        }

        return $query->get();
    }

    /**
     * Recherche spécifique pour les munitions
     */
    private function searchMunitions($request)
    {
        $query = Munition::with(['calibre', 'marquearme', 'service']);

        if ($request->filled('lot_fabrication')) {
            $query->where('lot_fabrication', 'ilike', '%' . $request->lot_fabrication . '%');
        }

        if ($request->filled('cat_munition')) {
            $query->where('cat_munition', 'ilike', '%' . $request->cat_munition . '%');
        }

        if ($request->has('calibres') && is_array($request->calibres) && count($request->calibres) > 0) {
            $query->whereIn('calibre_id', $request->calibres);
        }

        if ($request->has('marques') && is_array($request->marques) && count($request->marques) > 0) {
            $query->whereIn('marquearme_id', $request->marques);
        }

        if ($request->has('service_ids') && is_array($request->service_ids) && count($request->service_ids) > 0) {
            $query->whereIn('service_id', $request->service_ids);
        }

        if ($request->filled('date_peremption_debut')) {
            $query->where('date_peremption', '>=', $request->date_peremption_debut);
        }

        if ($request->filled('date_peremption_fin')) {
            $query->where('date_peremption', '<=', $request->date_peremption_fin);
        }

        if ($request->filled('created_date_debut')) {
            $query->whereDate('created_at', '>=', $request->created_date_debut);
        }

        if ($request->filled('created_date_fin')) {
            $query->whereDate('created_at', '<=', $request->created_date_fin);
        }

        return $query->get();
    }

    /**
     * Recherche spécifique pour les chargeurs
     */
    private function searchChargeurs($request)
    {
        $query = Chargeur::with(['calibre', 'service']);

        if ($request->filled('materiau')) {
            $query->where('materiau', 'ilike', '%' . $request->materiau . '%');
        }

        if ($request->filled('capacite')) {
            $query->where('capacite', $request->capacite);
        }

        if ($request->has('etats') && is_array($request->etats) && count($request->etats) > 0) {
            $query->whereIn('etat', $request->etats);
        }

        if ($request->has('calibres') && is_array($request->calibres) && count($request->calibres) > 0) {
            $query->whereIn('calibre_id', $request->calibres);
        }

        if ($request->has('service_ids') && is_array($request->service_ids) && count($request->service_ids) > 0) {
            $query->whereIn('service_id', $request->service_ids);
        }

        if ($request->filled('date_aqui_debut')) {
            $query->where('date_aqui', '>=', $request->date_aqui_debut);
        }

        if ($request->filled('date_aqui_fin')) {
            $query->where('date_aqui', '<=', $request->date_aqui_fin);
        }

        if ($request->filled('created_date_debut')) {
            $query->whereDate('created_at', '>=', $request->created_date_debut);
        }

        if ($request->filled('created_date_fin')) {
            $query->whereDate('created_at', '<=', $request->created_date_fin);
        }

        return $query->get();
    }

    /**
     * Recherche spécifique pour les accessoires
     */
    private function searchAccessoires($request)
    {
        $query = Accessoire::query();

        if ($request->filled('nom_access')) {
            $query->where('nom_access', 'ilike', '%' . $request->nom_access . '%');
        }

        if ($request->filled('type_access')) {
            $query->where('type_access', 'ilike', '%' . $request->type_access . '%');
        }

        if ($request->filled('created_date_debut')) {
            $query->whereDate('created_at', '>=', $request->created_date_debut);
        }

        if ($request->filled('created_date_fin')) {
            $query->whereDate('created_at', '<=', $request->created_date_fin);
        }

        return $query->get();
    }

    /**
     * Recherche spécifique pour le matériel spécifique
     */
    private function searchMaterielSpecifique($request)
    {
        $query = Materielspecifique::query();

        if ($request->filled('num_serie')) {
            $query->where('num_serie', 'ilike', '%' . $request->num_serie . '%');
        }

        if ($request->filled('nomMat')) {
            $query->where('nomMat', 'ilike', '%' . $request->nomMat . '%');
        }

        if ($request->filled('created_date_debut')) {
            $query->whereDate('created_at', '>=', $request->created_date_debut);
        }

        if ($request->filled('created_date_fin')) {
            $query->whereDate('created_at', '<=', $request->created_date_fin);
        }

        return $query->get();
    }

    /**
     * Recherche spécifique pour les affectations
     */
    private function searchAffectations($request)
    {
        $query = Affectarme::with(['grade', 'affectarm', 'affectchargeur', 'affectmunition', 'affectspecifique']);

        if ($request->filled('ordre')) {
            $query->where('ordre', 'ilike', '%' . $request->ordre . '%');
        }

        if ($request->filled('nom_prenomaffect')) {
            $query->where('nom_prenomaffect', 'ilike', '%' . $request->nom_prenomaffect . '%');
        }

        if ($request->filled('inco_affect')) {
            $query->where('inco_affect', 'ilike', '%' . $request->inco_affect . '%');
        }

        if ($request->has('grades') && is_array($request->grades) && count($request->grades) > 0) {
            $query->whereIn('grade_id', $request->grades);
        }

        if ($request->filled('date_affect_debut')) {
            $query->where('date_affect', '>=', $request->date_affect_debut);
        }

        if ($request->filled('date_affect_fin')) {
            $query->where('date_affect', '<=', $request->date_affect_fin);
        }

        if ($request->filled('created_date_debut')) {
            $query->whereDate('created_at', '>=', $request->created_date_debut);
        }

        if ($request->filled('created_date_fin')) {
            $query->whereDate('created_at', '<=', $request->created_date_fin);
        }

        return $query->get();
    }

    /**
     * Recherche spécifique pour les états de besoins
     */
    private function searchEtatBesoins($request)
    {
        $query = EtatbesoinArmema::with(['users']);

        if ($request->filled('designationarme')) {
            $query->where('designationarme', 'ilike', '%' . $request->designationarme . '%');
        }

        if ($request->has('etats') && is_array($request->etats) && count($request->etats) > 0) {
            $query->whereIn('etat', $request->etats);
        }

        if ($request->filled('numero_groupearme')) {
            $query->where('numero_groupearme', 'ilike', '%' . $request->numero_groupearme . '%');
        }

        if ($request->has('vu_cdu') && in_array($request->vu_cdu, ['0', '1'])) {
            $query->where('vu_cdu', $request->vu_cdu);
        }

        if ($request->has('paiement_valide') && in_array($request->paiement_valide, ['0', '1'])) {
            $query->where('paiement_valide', $request->paiement_valide);
        }

        if ($request->filled('date_paiement_debut')) {
            $query->where('date_paiement', '>=', $request->date_paiement_debut);
        }

        if ($request->filled('date_paiement_fin')) {
            $query->where('date_paiement', '<=', $request->date_paiement_fin);
        }

        if ($request->filled('created_date_debut')) {
            $query->whereDate('created_at', '>=', $request->created_date_debut);
        }

        if ($request->filled('created_date_fin')) {
            $query->whereDate('created_at', '<=', $request->created_date_fin);
        }

        return $query->get();
    }

    /**
     * Recherche spécifique pour les bons
     */
    private function searchBons($request)
    {
        $query = BonArmema::with(['service', 'grade', 'bonArmes', 'bonChargeurs', 'bonMunitions', 'bonSpecifiques', 'bonAccessoires']);

        if ($request->filled('ordre')) {
            $query->where('ordre', 'ilike', '%' . $request->ordre . '%');
        }

        if ($request->filled('nom')) {
            $query->where('nom', 'ilike', '%' . $request->nom . '%');
        }

        if ($request->filled('prenom')) {
            $query->where('prenom', 'ilike', '%' . $request->prenom . '%');
        }

        if ($request->filled('inco')) {
            $query->where('inco', 'ilike', '%' . $request->inco . '%');
        }

        if ($request->has('service_ids') && is_array($request->service_ids) && count($request->service_ids) > 0) {
            $query->whereIn('service_id', $request->service_ids);
        }

        if ($request->has('grades') && is_array($request->grades) && count($request->grades) > 0) {
            $query->whereIn('grade_id', $request->grades);
        }

        if ($request->filled('date_bon_debut')) {
            $query->where('date_bon', '>=', $request->date_bon_debut);
        }

        if ($request->filled('date_bon_fin')) {
            $query->where('date_bon', '<=', $request->date_bon_fin);
        }

        if ($request->filled('created_date_debut')) {
            $query->whereDate('created_at', '>=', $request->created_date_debut);
        }

        if ($request->filled('created_date_fin')) {
            $query->whereDate('created_at', '<=', $request->created_date_fin);
        }

        return $query->get();
    }

    /**
     * Exporter les résultats de recherche
     */
    public function export(Request $request)
    {
        $format = $request->input('export_format', 'excel');
        $typeEntite = session('recherche_armement_type', 'armes');
        $searchParams = session('recherche_armement_params', []);

        // Reconstruire la requête avec les mêmes filtres
        $request = new Request($searchParams);
        $resultats = collect();

        switch ($typeEntite) {
            case 'armes':
                $resultats = $this->searchArmes($request);
                break;
            case 'munitions':
                $resultats = $this->searchMunitions($request);
                break;
            case 'chargeurs':
                $resultats = $this->searchChargeurs($request);
                break;
            case 'accessoires':
                $resultats = $this->searchAccessoires($request);
                break;
            case 'materiel_specifique':
                $resultats = $this->searchMaterielSpecifique($request);
                break;
            case 'affectations':
                $resultats = $this->searchAffectations($request);
                break;
            case 'etat_besoins':
                $resultats = $this->searchEtatBesoins($request);
                break;
            case 'bons':
                $resultats = $this->searchBons($request);
                break;
        }

        switch ($format) {
            case 'pdf':
                return $this->exportPdf($resultats, $typeEntite);
            case 'excel':
                return $this->exportExcel($resultats, $typeEntite);
            case 'txt':
                return $this->exportTxt($resultats, $typeEntite);
            default:
                return redirect()->back()->with('error', 'Format d\'export non supporté');
        }
    }

    /**
     * Export en PDF
     */
    private function exportPdf($resultats, $typeEntite)
    {
        $pdf = Pdf::loadView('utilisateur.parc-armement.export-pdf', compact('resultats', 'typeEntite'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('parc-armement-' . $typeEntite . '-' . date('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Export en Excel
     */
    private function exportExcel($resultats, $typeEntite)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // En-têtes selon le type d'entité
        $headers = $this->getExcelHeaders($typeEntite);

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $sheet->getStyle($col . '1')->getFont()->setBold(true);
            $col++;
        }

        // Données
        $row = 2;
        foreach ($resultats as $item) {
            $this->fillExcelRow($sheet, $row, $item, $typeEntite);
            $row++;
        }

        // Auto-size columns
        foreach (range('A', $col) as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'parc-armement-' . $typeEntite . '-' . date('Y-m-d_H-i-s') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Export en TXT
     */
    private function exportTxt($resultats, $typeEntite)
    {
        $content = "RAPPORT DE RECHERCHE PARC ARMEMENT - " . strtoupper($typeEntite) . "\n";
        $content .= "Date: " . date('d/m/Y H:i:s') . "\n";
        $content .= str_repeat("=", 100) . "\n\n";

        foreach ($resultats as $item) {
            $content .= $this->formatTxtItem($item, $typeEntite);
            $content .= str_repeat("-", 100) . "\n\n";
        }

        $filename = 'parc-armement-' . $typeEntite . '-' . date('Y-m-d_H-i-s') . '.txt';

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Obtenir les en-têtes Excel selon le type d'entité
     */
    private function getExcelHeaders($typeEntite)
    {
        switch ($typeEntite) {
            case 'armes':
                return ['N° Série', 'Catégorie', 'Type', 'Marque', 'Calibre', 'Couleur', 'État', 'Date Création', 'Provenance', 'Service', 'Observation'];
            case 'munitions':
                return ['Catégorie', 'Lot Fabrication', 'Calibre', 'Marque', 'Service', 'Quantité', 'Date Péremption', 'Observation'];
            case 'chargeurs':
                return ['Matériau', 'Capacité', 'État', 'Calibre', 'Service', 'Quantité', 'Date Acquisition', 'Observation'];
            case 'accessoires':
                return ['Nom', 'Type', 'Quantité', 'Observation'];
            case 'materiel_specifique':
                return ['N° Série', 'Nom Matériel', 'Date Création'];
            case 'affectations':
                return ['Ordre', 'Nom Prénom', 'INCO', 'Grade', 'Date Affectation', 'Observation'];
            case 'etat_besoins':
                return ['Désignation', 'Quantité', 'État', 'Prix Unitaire', 'Prix Total', 'N° Groupe', 'Vu CDU', 'Paiement Validé', 'Date Paiement'];
            case 'bons':
                return ['Ordre', 'Nom', 'Prénom', 'INCO', 'Grade', 'Service', 'Date Bon', 'Motif', 'Observation'];
            default:
                return [];
        }
    }

    /**
     * Remplir une ligne Excel selon le type d'entité
     */
    private function fillExcelRow($sheet, $row, $item, $typeEntite)
    {
        $col = 0;
        switch ($typeEntite) {
            case 'armes':
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->numero_serie);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->categories->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->typearmes->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->marquearmes->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->calibres->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->couleur ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->etat);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->date_creation);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->provenance ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->services->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->observation ?? '-');
                break;
            case 'munitions':
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->cat_munition);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->lot_fabrication);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->calibre->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->marquearme->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->service->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->quant_munition);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->date_peremption);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->observe_numition ?? '-');
                break;
            case 'chargeurs':
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->materiau);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->capacite);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->etat);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->calibre->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->service->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->quant_chargeur);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->date_aqui);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->observe_chargeur ?? '-');
                break;
            case 'accessoires':
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->nom_access);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->type_access);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->quantite_access);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->observation_access ?? '-');
                break;
            case 'materiel_specifique':
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->num_serie);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->nomMat);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->created_at);
                break;
            case 'affectations':
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->ordre);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->nom_prenomaffect);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->inco_affect);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->grade->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->date_affect);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->obs_affect ?? '-');
                break;
            case 'etat_besoins':
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->designationarme);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->quantitearme);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->etat);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->prix_unitarme);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->prix_totalarme);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->numero_groupearme);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->vu_cdu ? 'Oui' : 'Non');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->paiement_valide ? 'Oui' : 'Non');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->date_paiement ?? '-');
                break;
            case 'bons':
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->ordre);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->nom);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->prenom);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->inco);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->grade->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->service->nom ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->date_bon);
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->motif ?? '-');
                $sheet->setCellValueByColumnAndRow(++$col, $row, $item->observation ?? '-');
                break;
        }
    }

    /**
     * Formater un élément pour l'export TXT
     */
    private function formatTxtItem($item, $typeEntite)
    {
        $content = "";
        switch ($typeEntite) {
            case 'armes':
                $content .= "N° Série: " . $item->numero_serie . "\n";
                $content .= "Catégorie: " . ($item->categories->nomCategorie ?? '-') . "\n";
                $content .= "Type: " . ($item->typearmes->nomTypearme ?? '-') . "\n";
                $content .= "Marque: " . ($item->marquearmes->nomMarquearme ?? '-') . "\n";
                $content .= "Calibre: " . ($item->calibres->nomCalibrearme ?? '-') . "\n";
                $content .= "Couleur: " . ($item->couleur ?? '-') . "\n";
                $content .= "État: " . $item->etat . "\n";
                $content .= "Date Création: " . $item->date_creation . "\n";
                $content .= "Provenance: " . ($item->provenance ?? '-') . "\n";
                $content .= "Service: " . ($item->services->nom ?? '-') . "\n";
                break;
            case 'munitions':
                $content .= "Catégorie: " . $item->cat_munition . "\n";
                $content .= "Lot Fabrication: " . $item->lot_fabrication . "\n";
                $content .= "Calibre: " . ($item->calibre->nomCalibrearme ?? '-') . "\n";
                $content .= "Marque: " . ($item->marquearme->nomMarquearme ?? '-') . "\n";
                $content .= "Service: " . ($item->service->nom ?? '-') . "\n";
                $content .= "Quantité: " . $item->quant_munition . "\n";
                $content .= "Date Péremption: " . $item->date_peremption . "\n";
                break;
            case 'chargeurs':
                $content .= "Matériau: " . $item->materiau . "\n";
                $content .= "Capacité: " . $item->capacite . "\n";
                $content .= "État: " . $item->etat . "\n";
                $content .= "Calibre: " . ($item->calibre->nomCalibrearme ?? '-') . "\n";
                $content .= "Service: " . ($item->service->nom ?? '-') . "\n";
                $content .= "Quantité: " . $item->quant_chargeur . "\n";
                $content .= "Date Acquisition: " . $item->date_aqui . "\n";
                break;
            case 'accessoires':
                $content .= "Nom: " . $item->nom_access . "\n";
                $content .= "Type: " . $item->type_access . "\n";
                $content .= "Quantité: " . $item->quantite_access . "\n";
                break;
            case 'materiel_specifique':
                $content .= "N° Série: " . $item->num_serie . "\n";
                $content .= "Nom Matériel: " . $item->nomMat . "\n";
                break;
            case 'affectations':
                $content .= "Ordre: " . $item->ordre . "\n";
                $content .= "Nom Prénom: " . $item->nom_prenomaffect . "\n";
                $content .= "INCO: " . $item->inco_affect . "\n";
                $content .= "Grade: " . ($item->grade->nom ?? '-') . "\n";
                $content .= "Date Affectation: " . $item->date_affect . "\n";
                break;
            case 'etat_besoins':
                $content .= "Désignation: " . $item->designationarme . "\n";
                $content .= "Quantité: " . $item->quantitearme . "\n";
                $content .= "État: " . $item->etat . "\n";
                $content .= "Prix Unitaire: " . $item->prix_unitarme . "\n";
                $content .= "Prix Total: " . $item->prix_totalarme . "\n";
                $content .= "N° Groupe: " . $item->numero_groupearme . "\n";
                break;
            case 'bons':
                $content .= "Ordre: " . $item->ordre . "\n";
                $content .= "Nom: " . $item->nom . "\n";
                $content .= "Prénom: " . $item->prenom . "\n";
                $content .= "INCO: " . $item->inco . "\n";
                $content .= "Grade: " . ($item->grade->nom ?? '-') . "\n";
                $content .= "Service: " . ($item->service->nom ?? '-') . "\n";
                $content .= "Date Bon: " . $item->date_bon . "\n";
                break;
        }
        return $content;
    }
}
