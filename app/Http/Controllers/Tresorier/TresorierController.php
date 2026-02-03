<?php

namespace App\Http\Controllers\Tresorier;

use App\Http\Controllers\Controller;
use App\Models\Besoin;
use App\Models\EtatbesoinArmema;
use App\Models\BesoinInformatique;
use App\Models\BesoinTransmission;
use App\Models\Initiale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TresorierController extends Controller
{
    /**
     * Afficher tous les états de besoins validés (non encore payés)
     */
    public function index()
    {
        // Récupérer les besoins véhicules validés mais non payés (hors casernement)
        $besoinsVehicules = Besoin::with(['users.services'])
            ->where(function($q) {
                $q->whereNull('type_besoin')
                  ->orWhere('type_besoin', '!=', 'casernement');
            })
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('libelle_etat_id');

        // Récupérer les besoins casernement validés mais non payés
        $besoinsCasernement = Besoin::with(['users.services', 'panne'])
            ->where('type_besoin', 'casernement')
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('libelle_etat_id');

        // Récupérer les besoins armement validés mais non payés
        $besoinsArmement = EtatbesoinArmema::with(['users.services'])
            ->whereIn('etat', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('libelle_etatarme_id');

        // Récupérer les besoins informatiques validés mais non payés
        $besoinsInformatiques = BesoinInformatique::with(['users.services'])
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('libelle_etat_info_id');

        // Récupérer les besoins transmissions validés mais non payés
        $besoinsTransmissions = BesoinTransmission::with(['users.services'])
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('libelle_etat_id');

        return view('tresorier.besoins.index', compact(
            'besoinsVehicules',
            'besoinsCasernement',
            'besoinsArmement',
            'besoinsInformatiques',
            'besoinsTransmissions'
        ));
    }

    /**
     * Afficher tous les paiements validés
     */
    public function paiementsValides()
    {
        // Récupérer les besoins véhicules payés (hors casernement)
        $besoinsVehicules = Besoin::with(['users.services'])
            ->where(function($q) {
                $q->whereNull('type_besoin')
                  ->orWhere('type_besoin', '!=', 'casernement');
            })
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', true)
            ->orderBy('date_paiement', 'desc')
            ->get()
            ->groupBy('libelle_etat_id');

        // Récupérer les besoins casernement payés
        $besoinsCasernement = Besoin::with(['users.services', 'panne'])
            ->where('type_besoin', 'casernement')
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', true)
            ->orderBy('date_paiement', 'desc')
            ->get()
            ->groupBy('libelle_etat_id');

        // Récupérer les besoins armement payés
        $besoinsArmement = EtatbesoinArmema::with(['users.services'])
            ->whereIn('etat', ['valide', 'validé'])
            ->where('paiement_valide', true)
            ->orderBy('date_paiement', 'desc')
            ->get()
            ->groupBy('libelle_etatarme_id');

        // Récupérer les besoins informatiques payés
        $besoinsInformatiques = BesoinInformatique::with(['users.services'])
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', true)
            ->orderBy('date_paiement', 'desc')
            ->get()
            ->groupBy('libelle_etat_info_id');

        // Récupérer les besoins transmissions payés
        $besoinsTransmissions = BesoinTransmission::with(['users.services'])
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', true)
            ->orderBy('date_paiement', 'desc')
            ->get()
            ->groupBy('libelle_etat_id');

        return view('tresorier.besoins.payes', compact(
            'besoinsVehicules',
            'besoinsCasernement',
            'besoinsArmement',
            'besoinsInformatiques',
            'besoinsTransmissions'
        ));
    }

    /**
     * Afficher les détails d'un état de besoin véhicule
     */
    public function showVehicule($libelle_etat_id)
    {
        $besoins = Besoin::with(['users.services'])
            ->where('libelle_etat_id', $libelle_etat_id)
            ->whereIn('statut', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        return view('tresorier.besoins.show-vehicule', compact('besoins'));
    }

    /**
     * Afficher les détails d'un état de besoin armement
     */
    public function showArmement($libelle_etatarme_id)
    {
        $besoins = EtatbesoinArmema::with(['users.services'])
            ->where('libelle_etatarme_id', $libelle_etatarme_id)
            ->whereIn('etat', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        return view('tresorier.besoins.show-armement', compact('besoins'));
    }

    /**
     * Afficher les détails d'un état de besoin informatique
     */
    public function showInformatique($libelle_etat_info_id)
    {
        $besoins = BesoinInformatique::with(['users.services'])
            ->where('libelle_etat_info_id', $libelle_etat_info_id)
            ->whereIn('statut', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        return view('tresorier.besoins.show-informatique', compact('besoins'));
    }

    /**
     * Afficher les détails d'un état de besoin transmission
     */
    public function showTransmission($libelle_etat_id)
    {
        $besoins = BesoinTransmission::with(['users.services'])
            ->where('libelle_etat_id', $libelle_etat_id)
            ->whereIn('statut', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        return view('tresorier.besoins.show-transmission', compact('besoins'));
    }

    /**
     * Imprimer un état de besoin véhicule
     */
    public function printVehicule($libelle_etat_id)
    {
        $besoins = Besoin::with(['users.services'])
            ->where('libelle_etat_id', $libelle_etat_id)
            ->whereIn('statut', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        $initiales = Initiale::first();

        return view('tresorier.besoins.print-vehicule', compact('besoins', 'initiales'));
    }

    /**
     * Imprimer un état de besoin armement
     */
    public function printArmement($libelle_etatarme_id)
    {
        $besoins = EtatbesoinArmema::with(['users.services'])
            ->where('libelle_etatarme_id', $libelle_etatarme_id)
            ->whereIn('etat', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        $initiales = Initiale::first();

        return view('tresorier.besoins.print-armement', compact('besoins', 'initiales'));
    }

    /**
     * Imprimer un état de besoin informatique
     */
    public function printInformatique($libelle_etat_info_id)
    {
        $besoins = BesoinInformatique::with(['users.services'])
            ->where('libelle_etat_info_id', $libelle_etat_info_id)
            ->whereIn('statut', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        $initiales = Initiale::first();

        return view('tresorier.besoins.print-informatique', compact('besoins', 'initiales'));
    }

    /**
     * Imprimer un état de besoin transmission
     */
    public function printTransmission($libelle_etat_id)
    {
        $besoins = BesoinTransmission::with(['users.services'])
            ->where('libelle_etat_id', $libelle_etat_id)
            ->whereIn('statut', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        $initiales = Initiale::first();

        return view('tresorier.besoins.print-transmission', compact('besoins', 'initiales'));
    }

    /**
     * Valider le paiement d'un état de besoin véhicule
     */
    public function validerPaiementVehicule($libelle_etat_id)
    {
        $besoins = Besoin::where('libelle_etat_id', $libelle_etat_id)
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé.');
        }

        foreach ($besoins as $besoin) {
            $besoin->paiement_valide = true;
            $besoin->date_paiement = now();
            $besoin->save();
        }

        return redirect()->route('tresorier.besoins.index')
            ->with('success', 'Paiement validé avec succès!');
    }

    /**
     * Valider le paiement d'un état de besoin armement
     */
    public function validerPaiementArmement($libelle_etatarme_id)
    {
        $besoins = EtatbesoinArmema::where('libelle_etatarme_id', $libelle_etatarme_id)
            ->whereIn('etat', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé.');
        }

        foreach ($besoins as $besoin) {
            $besoin->paiement_valide = true;
            $besoin->date_paiement = now();
            $besoin->save();
        }

        return redirect()->route('tresorier.besoins.index')
            ->with('success', 'Paiement validé avec succès!');
    }

    /**
     * Valider le paiement d'un état de besoin informatique
     */
    public function validerPaiementInformatique($libelle_etat_info_id)
    {
        $besoins = BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_info_id)
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé.');
        }

        foreach ($besoins as $besoin) {
            $besoin->paiement_valide = true;
            $besoin->date_paiement = now();
            $besoin->save();
        }

        return redirect()->route('tresorier.besoins.index')
            ->with('success', 'Paiement validé avec succès!');
    }

    /**
     * Valider le paiement d'un état de besoin transmission
     */
    public function validerPaiementTransmission($libelle_etat_id)
    {
        $besoins = BesoinTransmission::where('libelle_etat_id', $libelle_etat_id)
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé.');
        }

        foreach ($besoins as $besoin) {
            $besoin->paiement_valide = true;
            $besoin->date_paiement = now();
            $besoin->save();
        }

        return redirect()->route('tresorier.besoins.index')
            ->with('success', 'Paiement validé avec succès!');
    }

    /**
     * Afficher le détail d'un état de besoin casernement
     */
    public function showCasernement($libelle_etat_id)
    {
        $besoins = Besoin::with(['users.services', 'panne'])
            ->where('libelle_etat_id', $libelle_etat_id)
            ->where('type_besoin', 'casernement')
            ->whereIn('statut', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        return view('tresorier.besoins.show-casernement', compact('besoins'));
    }

    /**
     * Imprimer un état de besoin casernement
     */
    public function printCasernement($libelle_etat_id)
    {
        $besoins = Besoin::with(['users.services', 'panne'])
            ->where('libelle_etat_id', $libelle_etat_id)
            ->where('type_besoin', 'casernement')
            ->whereIn('statut', ['valide', 'validé'])
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé ou non validé.');
        }

        $initiales = Initiale::first();

        return view('tresorier.besoins.print-casernement', compact('besoins', 'initiales'));
    }

    /**
     * Valider le paiement d'un état de besoin casernement
     */
    public function validerPaiementCasernement($libelle_etat_id)
    {
        $besoins = Besoin::where('libelle_etat_id', $libelle_etat_id)
            ->where('type_besoin', 'casernement')
            ->whereIn('statut', ['valide', 'validé'])
            ->where('paiement_valide', false)
            ->get();

        if ($besoins->isEmpty()) {
            return redirect()->route('tresorier.besoins.index')
                ->with('error', 'État de besoin non trouvé.');
        }

        foreach ($besoins as $besoin) {
            $besoin->paiement_valide = true;
            $besoin->date_paiement = now();
            $besoin->save();
        }

        return redirect()->route('tresorier.besoins.index')
            ->with('success', 'Paiement validé avec succès!');
    }
}
