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

class ArmeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $armesAffectees = AffectArm::pluck('arme_id')->toArray(); // Liste des armes déjà affectées

        $armes = Arme::whereNotIn('id', $armesAffectees)->get(); // Armes non affectées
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
}
