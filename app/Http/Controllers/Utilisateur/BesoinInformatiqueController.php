<?php

namespace App\Http\Controllers\Utilisateur;

use App\Models\BesoinInformatique;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class BesoinInformatiqueController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groupedBesoinsInfos = BesoinInformatique::with('users')
                          ->where('user_id', auth()->id())
                          ->orderBy('created_at', 'desc')
                          ->get()
                          ->groupBy('libelle_etat_info');

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins informatiques',
            'description' => 'L\'utilisateur a consulté la liste des états de besoins informatiques',
        ]);

        return view('utilisateur.besoinsinformatiques.index', compact('groupedBesoinsInfos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userId = auth()->id();

        $besoinsInfos = BesoinInformatique::with('users')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('libelle_etat_info');

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins informatiques',
            'description' => 'L\'utilisateur a accédé au formulaire de création d\'état de besoins informatiques',
        ]);

        return view('utilisateur.besoinsinformatiques.create', [
            'groupedBesoinsInfos' => $besoinsInfos
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'libelle_etat_info' => 'required|string',
            'designations_info' => 'required|array|min:1',
            'designations_info.*.designation_info' => 'required|string|max:255',
            'designations_info.*.quantite_info' => 'required|numeric|min:1',
            'designations_info.*.prix_unit_info' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Générer le numéro séquentiel pour ce groupe
            $lastGroup = BesoinInformatique::latest('created_at')->first();
            $groupNumber = $lastGroup ? intval(substr($lastGroup->numero_groupe_info, -3)) + 1 : 1;
            $numeroGroupe = 'EBI-' . now()->format('Y') . '-' . str_pad($groupNumber, 3, '0', STR_PAD_LEFT);

            // Créer l'identifiant de groupe
            $libelleEtatInfoId = Str::uuid();

            foreach ($request->designations_info as $item) {
                BesoinInformatique::create([
                    'numero_groupe_info' => $numeroGroupe,
                    'libelle_etat_info' => $request->libelle_etat_info,
                    'libelle_etat_info_id' => $libelleEtatInfoId,
                    'designation_info' => $item['designation_info'],
                    'quantite_info' => $item['quantite_info'],
                    'prix_unit_info' => $item['prix_unit_info'],
                    'prix_total_info' => round($item['quantite_info'] * $item['prix_unit_info'], 2),
                    'statut' => 'en attente',
                    'user_id' => auth()->id(),
                    'created_at' => now(),
                ]);
            }

            DB::commit();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins informatiques',
                'description' => 'L\'utilisateur a créé un nouvel état de besoins informatiques : ' . $request->libelle_etat_info,
            ]);

            return redirect()->route('utilisateur.besoinsinformatiques.index')
                ->with('success', 'État de besoins informatiques créé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la création : ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($libelle_etat_info_id)
    {
        $besoinsInfos = BesoinInformatique::with('users')
            ->where('libelle_etat_info_id', $libelle_etat_info_id)
            ->get();

        if ($besoinsInfos->isEmpty()) {
            return redirect()->route('utilisateur.besoinsinformatiques.index')
                ->with('error', 'État de besoins informatiques introuvable.');
        }

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins informatiques',
            'description' => 'L\'utilisateur a consulté le détail d\'un état de besoins informatiques',
        ]);

        return view('utilisateur.besoinsinformatiques.show', compact('besoinsInfos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($libelle_etat_info_id)
    {
        $besoinsInfos = BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_info_id)->get();

        if ($besoinsInfos->isEmpty()) {
            return redirect()->route('utilisateur.besoinsinformatiques.index')
                ->with('error', 'État de besoins informatiques introuvable.');
        }

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins informatiques',
            'description' => 'L\'utilisateur a accédé au formulaire de modification d\'un état de besoins informatiques',
        ]);

        return view('utilisateur.besoinsinformatiques.edit', compact('besoinsInfos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $libelle_etat_info_id)
    {
        $request->validate([
            'libelle_etat_info' => 'required|string',
            'designations_info' => 'required|array|min:1',
            'designations_info.*.designation_info' => 'required|string|max:255',
            'designations_info.*.quantite_info' => 'required|numeric|min:1',
            'designations_info.*.prix_unit_info' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Supprimer les anciennes entrées
            BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_info_id)->delete();

            // Récupérer le numéro de groupe existant
            $firstBesoin = BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_info_id)->first();
            $numeroGroupe = $firstBesoin ? $firstBesoin->numero_groupe_info : 'EBI-' . now()->format('Y') . '-001';

            // Créer les nouvelles entrées
            foreach ($request->designations_info as $item) {
                BesoinInformatique::create([
                    'numero_groupe_info' => $numeroGroupe,
                    'libelle_etat_info' => $request->libelle_etat_info,
                    'libelle_etat_info_id' => $libelle_etat_info_id,
                    'designation_info' => $item['designation_info'],
                    'quantite_info' => $item['quantite_info'],
                    'prix_unit_info' => $item['prix_unit_info'],
                    'prix_total_info' => round($item['quantite_info'] * $item['prix_unit_info'], 2),
                    'statut' => 'en attente',
                    'user_id' => auth()->id(),
                ]);
            }

            DB::commit();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins informatiques',
                'description' => 'L\'utilisateur a modifié l\'état de besoins informatiques : ' . $request->libelle_etat_info,
            ]);

            return redirect()->route('utilisateur.besoinsinformatiques.index')
                ->with('success', 'État de besoins informatiques modifié avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erreur lors de la modification : ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($libelle_etat_info_id)
    {
        try {
            $besoinsInfos = BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_info_id)->get();

            if ($besoinsInfos->isEmpty()) {
                return redirect()->route('utilisateur.besoinsinformatiques.index')
                    ->with('error', 'État de besoins informatiques introuvable.');
            }

            $libelleEtat = $besoinsInfos->first()->libelle_etat_info;

            BesoinInformatique::where('libelle_etat_info_id', $libelle_etat_info_id)->delete();

            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'État de besoins informatiques',
                'description' => 'L\'utilisateur a supprimé l\'état de besoins informatiques : ' . $libelleEtat,
            ]);

            return redirect()->route('utilisateur.besoinsinformatiques.index')
                ->with('success', 'État de besoins informatiques supprimé avec succès.');

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    /**
     * Imprimer l'état de besoins informatiques
     */
    public function print($libelle_etat_info_id)
    {
        $besoinsInfos = BesoinInformatique::with('users')
            ->where('libelle_etat_info_id', $libelle_etat_info_id)
            ->get();

        if ($besoinsInfos->isEmpty()) {
            return redirect()->route('utilisateur.besoinsinformatiques.index')
                ->with('error', 'État de besoins informatiques introuvable.');
        }

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'État de besoins informatiques',
            'description' => 'L\'utilisateur a imprimé l\'état de besoins informatiques : ' . $besoinsInfos->first()->libelle_etat_info,
        ]);

        $pdf = PDF::loadView('utilisateur.besoinsinformatiques.print', compact('besoinsInfos'));
        return $pdf->download('etat_besoins_informatiques_' . $libelle_etat_info_id . '.pdf');
    }
}
