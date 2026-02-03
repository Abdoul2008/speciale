<?php

namespace App\Http\Controllers;

use App\Models\Panne;
use App\Models\Besoin;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PanneController extends Controller
{
    /**
     * Afficher la liste des pannes
     */
    public function index(Request $request)
    {
        $query = Panne::with(['service', 'user']);

        // Filtres
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('niveau_urgence')) {
            $query->where('niveau_urgence', $request->niveau_urgence);
        }

        if ($request->filled('type_panne')) {
            $query->where('type_panne', $request->type_panne);
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        if ($request->filled('date_debut')) {
            $query->whereDate('date_declaration', '>=', $request->date_debut);
        }

        if ($request->filled('date_fin')) {
            $query->whereDate('date_declaration', '<=', $request->date_fin);
        }

        // Restriction par service pour les utilisateurs non-admin
        if (!Auth::user()->hasRole(['admin', 'super_admin'])) {
            $query->where('service_id', Auth::user()->service_id);
        }

        $pannes = $query->latest('date_declaration')->paginate(20);
        $services = Service::orderBy('nom')->get();

        return view('pannes.index', compact('pannes', 'services'));
    }

    /**
     * Afficher le formulaire de déclaration d'une panne
     */
    public function create()
    {
        $services = Service::orderBy('nom')->get();
        return view('pannes.create', compact('services'));
    }

    /**
     * Enregistrer une nouvelle panne
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'type_panne' => 'required|in:electricite,plomberie,infrastructure,batiment,menuiserie,climatisation,equipement,autre',
            'materiel_concerne' => 'nullable|string|max:255',
            'description_panne' => 'required|string',
            'niveau_urgence' => 'required|in:faible,moyen,urgent,critique',
            'date_constat' => 'nullable|date',
            'observations' => 'nullable|string',
            'photos.*' => 'nullable|image|max:5120', // 5MB max
            'documents.*' => 'nullable|file|max:10240', // 10MB max
        ]);

        DB::beginTransaction();
        try {
            // Générer le code de la panne
            $validated['code_panne'] = Panne::genererCodePanne();
            $validated['user_id'] = Auth::id();
            $validated['date_declaration'] = now();
            $validated['statut'] = 'declaree';

            // Gérer l'upload des photos
            $photos = [];
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('pannes/photos', 'public');
                    $photos[] = $path;
                }
            }
            $validated['photos'] = $photos;

            // Gérer l'upload des documents
            $documents = [];
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $document) {
                    $path = $document->store('pannes/documents', 'public');
                    $documents[] = [
                        'nom' => $document->getClientOriginalName(),
                        'path' => $path
                    ];
                }
            }
            $validated['documents'] = $documents;

            $panne = Panne::create($validated);

            DB::commit();

            return redirect()->route('pannes.show', $panne)
                ->with('success', 'Panne déclarée avec succès. Code: ' . $panne->code_panne);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la déclaration de la panne: ' . $e->getMessage());
        }
    }

    /**
     * Afficher les détails d'une panne
     */
    public function show(Panne $panne)
    {
        $panne->load(['service', 'user', 'besoins.users']);
        return view('pannes.show', compact('panne'));
    }

    /**
     * Afficher le formulaire de modification d'une panne
     */
    public function edit(Panne $panne)
    {
        $services = Service::orderBy('nom')->get();
        return view('pannes.edit', compact('panne', 'services'));
    }

    /**
     * Mettre à jour une panne
     */
    public function update(Request $request, Panne $panne)
    {
        $validated = $request->validate([
            'type_panne' => 'required|in:electricite,plomberie,infrastructure,batiment,menuiserie,climatisation,equipement,autre',
            'materiel_concerne' => 'nullable|string|max:255',
            'description_panne' => 'required|string',
            'niveau_urgence' => 'required|in:faible,moyen,urgent,critique',
            'statut' => 'required|in:declaree,en_analyse,besoin_cree,en_attente_appro,en_reparation,resolue,cloturee',
            'date_constat' => 'nullable|date',
            'diagnostic' => 'nullable|string',
            'solution_appliquee' => 'nullable|string',
            'observations' => 'nullable|string',
            'cout_reel' => 'nullable|numeric|min:0',
            'photos.*' => 'nullable|image|max:5120',
            'documents.*' => 'nullable|file|max:10240',
        ]);

        DB::beginTransaction();
        try {
            // Mettre à jour la date de résolution si statut est résolue ou clôturée
            if (in_array($validated['statut'], ['resolue', 'cloturee']) && !$panne->date_resolution) {
                $validated['date_resolution'] = now();
            }

            // Gérer les nouvelles photos
            if ($request->hasFile('photos')) {
                $photos = $panne->photos ?? [];
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('pannes/photos', 'public');
                    $photos[] = $path;
                }
                $validated['photos'] = $photos;
            }

            // Gérer les nouveaux documents
            if ($request->hasFile('documents')) {
                $documents = $panne->documents ?? [];
                foreach ($request->file('documents') as $document) {
                    $path = $document->store('pannes/documents', 'public');
                    $documents[] = [
                        'nom' => $document->getClientOriginalName(),
                        'path' => $path
                    ];
                }
                $validated['documents'] = $documents;
            }

            $panne->update($validated);

            DB::commit();

            return redirect()->route('pannes.show', $panne)
                ->with('success', 'Panne mise à jour avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Supprimer une panne
     */
    public function destroy(Panne $panne)
    {
        try {
            // Vérifier si des besoins sont liés
            if ($panne->besoins()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Impossible de supprimer une panne ayant des besoins associés.');
            }

            $panne->delete();

            return redirect()->route('pannes.index')
                ->with('success', 'Panne supprimée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Afficher le formulaire de création de besoin pour une panne
     */
    public function creerBesoin(Panne $panne)
    {
        if (!$panne->peutCreerBesoin()) {
            return redirect()->back()
                ->with('error', 'Impossible de créer un besoin pour cette panne.');
        }

        return view('pannes.creer-besoin', compact('panne'));
    }

    /**
     * Enregistrer un besoin lié à une panne
     */
    public function storeBesoin(Request $request, Panne $panne)
    {
        $validated = $request->validate([
            'designation' => 'required|string|max:255',
            'quantite' => 'required|numeric|min:1',
            'prix_unit' => 'nullable|numeric|min:0',
            'observeB' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Créer le besoin
            $validated['type_besoin'] = 'panne';
            $validated['panne_id'] = $panne->id;
            $validated['service_id'] = $panne->service_id;
            $validated['user_id'] = Auth::id();
            $validated['statut'] = 'en_attente';
            $validated['libelle_etat'] = 'Besoin lié à panne ' . $panne->code_panne;
            $validated['libelle_etat_id'] = $panne->id;

            if (isset($validated['prix_unit'])) {
                $validated['prix_total'] = $validated['prix_unit'] * $validated['quantite'];
            }

            $besoin = Besoin::create($validated);

            // Mettre à jour le statut de la panne
            $panne->update(['statut' => 'besoin_cree']);

            DB::commit();

            return redirect()->route('pannes.show', $panne)
                ->with('success', 'État de besoin créé avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la création du besoin: ' . $e->getMessage());
        }
    }

    /**
     * Supprimer une photo
     */
    public function deletePhoto(Panne $panne, $index)
    {
        try {
            $photos = $panne->photos ?? [];

            if (isset($photos[$index])) {
                // Supprimer le fichier
                Storage::disk('public')->delete($photos[$index]);

                // Retirer de la liste
                unset($photos[$index]);
                $panne->photos = array_values($photos);
                $panne->save();

                return response()->json(['success' => true]);
            }

            return response()->json(['success' => false, 'message' => 'Photo non trouvée'], 404);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Supprimer un document
     */
    public function deleteDocument(Panne $panne, $index)
    {
        try {
            $documents = $panne->documents ?? [];

            if (isset($documents[$index])) {
                // Supprimer le fichier
                Storage::disk('public')->delete($documents[$index]['path']);

                // Retirer de la liste
                unset($documents[$index]);
                $panne->documents = array_values($documents);
                $panne->save();

                return response()->json(['success' => true]);
            }

            return response()->json(['success' => false, 'message' => 'Document non trouvé'], 404);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Tableau de bord des pannes
     */
    public function dashboard()
    {
        $serviceId = Auth::user()->service_id;
        $isAdmin = Auth::user()->hasRole(['admin', 'super_admin']);

        $query = Panne::query();
        if (!$isAdmin) {
            $query->where('service_id', $serviceId);
        }

        $stats = [
            'total' => $query->count(),
            'declarees' => (clone $query)->where('statut', 'declaree')->count(),
            'en_cours' => (clone $query)->whereIn('statut', ['en_analyse', 'besoin_cree', 'en_attente_appro', 'en_reparation'])->count(),
            'resolues' => (clone $query)->whereIn('statut', ['resolue', 'cloturee'])->count(),
            'urgentes' => (clone $query)->whereIn('niveau_urgence', ['urgent', 'critique'])
                ->whereNotIn('statut', ['resolue', 'cloturee'])
                ->count(),
        ];

        // Pannes récentes
        $pannesRecentes = (clone $query)
            ->with(['service', 'user'])
            ->latest('date_declaration')
            ->limit(10)
            ->get();

        // Pannes urgentes non résolues
        $pannesUrgentes = (clone $query)
            ->with(['service', 'user'])
            ->whereIn('niveau_urgence', ['urgent', 'critique'])
            ->whereNotIn('statut', ['resolue', 'cloturee'])
            ->latest('date_declaration')
            ->get();

        return view('pannes.dashboard', compact('stats', 'pannesRecentes', 'pannesUrgentes'));
    }
}
