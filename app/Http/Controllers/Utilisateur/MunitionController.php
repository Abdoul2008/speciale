<?php

namespace App\Http\Controllers\Utilisateur;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Calibre;
use App\Models\Service;
use App\Models\Activity;
use App\Models\Munition;
use App\Models\Marquearme;
use Illuminate\Http\Request;
use App\Models\MunitionCompte;
use App\Models\CategorieMunition;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreMunitionRequest;
use App\Http\Requests\UpdateMunitionRequest;
use App\Models\CallibreCat;

class MunitionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        $calibres = Calibre::all();
        $marquearmes = Marquearme::all();
        $categoriesMunitions = CategorieMunition::all();
        $calibreCats = CallibreCat::all();
        $munitions = Munition::all();
        $services = Service::all();
        Activity::create([
                            'user_id' => auth()->id(),
                            'action' => 'Munitions de l\'arme ',
                            'description' => 'L\'utilisateur a consulté la liste des munitions d\'arme',
                        ]);
        return view('utilisateur.munitions.index', compact('calibres','munitions','marquearmes', 'services','categoriesMunitions','calibreCats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $calibres = Calibre::all();
        $marquearmes = Marquearme::all();
        $categoriesMunitions = CategorieMunition::all();
        $user = Auth::user();
        $services = $user->services;
        $calibreCats = CallibreCat::all();
        $munitions = Munition::where('created_by', auth()->id())
        ->with(['calibre', 'marquearme'])
        ->orderBy('created_at', 'desc')
        ->get();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Création d\'une munition',
            'description' => "L'utilisateur est sur la page de creation d\'une munition",
        ]);
        return view('utilisateur.munitions.create', compact('calibres','marquearmes','munitions', 'services', 'categoriesMunitions', 'calibreCats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMunitionRequest $request)
    {
        // Validation des données du formulaire
        $validated = $request->validate([
            'cat_munition'   => ['required', 'string', 'max:255'],
            'lot_fabrication' => 'required|date',
            'calibre_id'             => ['nullable', 'exists:calibres,id'],
            'marquearme_id'             => ['nullable', 'exists:marquearmes,id'],
            'service_id'       => ['nullable', 'exists:services,id'],
            'quant_munition'      => ['required', 'integer'],
            'observe_numition'      => ['nullable', 'string'],
            'autre'       => ['nullable', 'string', 'max:255'],

        ]);
        $validated['date_peremption'] = Carbon::parse($validated['lot_fabrication'])->addYears(10);
            $validated['created_by'] = auth()->id();
        // Création du véhicule avec les données validées et la photo, si présente
        $munition = Munition::create($validated);
            Activity::create([
                'user_id' => auth()->id(),
                'action' => 'Création de munition',
                'description' => "L'utilisateur a fait l'enregistré d'une munition : {$validated['marquearme_id']} {$validated['calibre_id']}",
            ]);
                // Redirection vers la page de création du complément, avec l’ID de la munition
                return redirect()->route('utilisateur.munitioncomptes.create', ['munition' => $munition->id])
                     ->with('success', 'Veuillez compléter les informations.');

    }




    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $munitions = Munition::find($id);
        $marquearmes = Marquearme::all();
        $categoriesMunitions = CategorieMunition::all();
        $services = Service::all();
        $calibres = Calibre::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation de munition',
            'description' => "L'utilisateur a consulté la munition ID : {$munitions->id}",
        ]);
        return view('utilisateur.munitions.show', compact('munitions','marquearmes', 'calibres', 'services'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Munition $munition)
    {
        $marquearmes = Marquearme::all();
        $user = Auth::user();
        $services = $user->services;
        $calibres = Calibre::all();
        $categoriesMunitions = CategorieMunition::all();
        $calibreCats = CallibreCat::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Modification de munition',
            'description' => "L'utilisateur est sur la page de modification d\'une munition",
        ]);
        return view('utilisateur.munitions.edit', compact('marquearmes', 'calibres', 'munition', 'services', 'categoriesMunitions', 'calibreCats'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateMunitionRequest $request, $id)
{
    $munition = Munition::findOrFail($id);


    // Mets à jour les autres champs
    $munition->update([
        'cat_munition' => $request->cat_munition,
        'lot_fabrication' => $request->lot_fabrication,
        'service_id' => $request->service_id,
        'calibre_id' => $request->calibre_id,
        'marquearme_id' => $request->marquearme_id,
        'quant_munition' => $request->quant_munition,
        'observe_numition' => $request->observe_numition,
        'autre' => $request->autre,
    ]);
            $validated = $request->validated();
            $validated['updated_by'] = auth()->id();
            $munition->update($validated);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Mise à jour de munition',
            'description' => "L'utilisateur a modifié la munition ID : {$munition->id} - Nom : {$request->calibre_id} {$request->marquearme_id}",
        ]);
    return redirect($request->input('redirect_url', route('utilisateur.munitions.index')))->with('success', 'Munition mis à jour avec succès');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Munition $munition)
    {
        $munition->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression de munition',
            'description' => "L'utilisateur a supprimé la munition ID : {$munition->id} - Nom : {$munition->calibre_id} {$munition->marquearme_id}",
        ]);
        return back()->with('error', 'Munition supprimer avec succès');
    }

// public function getComptes($id)
// {
//     $comptes = MunitionCompte::where('munition_id', $id)
//                 ->select('id', 'cat_nom', 'nombre')
//                 ->get();

//     return response()->json($comptes);
// }


    public function getComptes($id)
    {

        $info = MunitionCompte::where('munition_id','=',$id)
        ->select('id','cat_nom')->get();

        return response()->json($info);
    }

    /**
     * Récupère les calibres par catégorie de munition
     */
    public function getCalibresByCategorie($categorieId)
    {
        $calibres = CallibreCat::where('categorie_munition_id', $categorieId)
                    ->select('id', 'calibre_cat')
                    ->get();

        return response()->json($calibres);
    }


}
