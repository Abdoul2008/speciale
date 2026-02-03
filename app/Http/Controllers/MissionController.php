<?php

namespace App\Http\Controllers;

use App\Models\Mission;
use App\Models\MissionDemande;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MissionController extends Controller
{
    /**
     * Liste des missions de l'utilisateur connecté
     */
    public function index()
    {
        $missions = Mission::with('demandes', 'createur')
            ->where('created_by', Auth::id())
            ->latest()
            ->paginate(15);

        return view('missions.index', compact('missions'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('missions.create');
    }

    /**
     * Enregistrer une nouvelle mission
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_chef' => 'required|string|max:255',
            'prenom_chef' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'nombre_mois' => 'required|integer|min:1|max:60',
            'ordre_mission' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'nombre_elements' => 'required|integer|min:1',
            'description' => 'nullable|string',

            // Demandes par parc
            'demandes' => 'required|array|min:1',
            'demandes.*.type_parc' => 'required|in:informatique,auto,armement,transmission,casernement',
            'demandes.*.objet_demande' => 'required|string|max:255',
            'demandes.*.quantite' => 'required|integer|min:1',
            'demandes.*.observation' => 'nullable|string',
        ]);

        // Upload du fichier si présent
        if ($request->hasFile('ordre_mission')) {
            $validated['ordre_mission'] = $request->file('ordre_mission')->store('missions/ordres', 'public');
        }

        $validated['created_by'] = Auth::id();

        // Créer la mission
        $mission = Mission::create($validated);

        // Créer les demandes et collecter les types de parcs
        $parcsNotifies = [];
        foreach ($validated['demandes'] as $demande) {
            $mission->demandes()->create($demande);
            $parcsNotifies[] = $demande['type_parc'];
        }

        // Obtenir les types de parcs uniques
        $parcsNotifies = array_unique($parcsNotifies);

        // Envoyer des notifications aux admins de chaque parc concerné
        $this->envoyerNotificationsParcs($mission, $parcsNotifies);

        return redirect()->route('missions.show', $mission)
            ->with('success', 'Mission créée avec succès. Les demandes ont été envoyées aux parcs concernés.');
    }

    /**
     * Afficher les détails d'une mission
     */
    public function show(Mission $mission)
    {
        $mission->load('demandes', 'createur');

        return view('missions.show', compact('mission'));
    }

    /**
     * Formulaire d'édition
     */
    public function edit(Mission $mission)
    {
        $mission->load('demandes');

        return view('missions.edit', compact('mission'));
    }

    /**
     * Mettre à jour une mission
     */
    public function update(Request $request, Mission $mission)
    {
        $validated = $request->validate([
            'nom_chef' => 'required|string|max:255',
            'prenom_chef' => 'required|string|max:255',
            'date_debut' => 'required|date',
            'nombre_mois' => 'required|integer|min:1|max:60',
            'ordre_mission' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'nombre_elements' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'statut' => 'required|in:en_cours,terminee,annulee',
        ]);

        // Upload du fichier si présent
        if ($request->hasFile('ordre_mission')) {
            // Supprimer l'ancien fichier
            if ($mission->ordre_mission) {
                Storage::disk('public')->delete($mission->ordre_mission);
            }
            $validated['ordre_mission'] = $request->file('ordre_mission')->store('missions/ordres', 'public');
        }

        $mission->update($validated);

        return redirect()->route('missions.show', $mission)
            ->with('success', 'Mission mise à jour avec succès.');
    }

    /**
     * Supprimer une mission
     */
    public function destroy(Mission $mission)
    {
        // Supprimer le fichier
        if ($mission->ordre_mission) {
            Storage::disk('public')->delete($mission->ordre_mission);
        }

        $mission->delete();

        return redirect()->route('missions.index')
            ->with('success', 'Mission supprimée avec succès.');
    }

    /**
     * Afficher les demandes pour un admin de parc
     */
    public function mesDemandes()
    {
        $user = Auth::user();

        // Déterminer le type de parc selon le rôle
        $typeParc = $this->getTypeParcFromRole();

        if (!$typeParc) {
            abort(403, 'Vous n\'avez pas accès à cette section.');
        }

        $demandes = MissionDemande::with('mission')
            ->where('type_parc', $typeParc)
            ->latest()
            ->paginate(20);

        return view('missions.mes-demandes', compact('demandes', 'typeParc'));
    }

    /**
     * Traiter une demande (admin parc)
     */
    public function traiterDemande(Request $request, MissionDemande $demande)
    {
        $validated = $request->validate([
            'statut' => 'required|in:traite,livre,refuse',
            'reponse_parc' => 'nullable|string',
        ]);

        $demande->update([
            'statut' => $validated['statut'],
            'reponse_parc' => $validated['reponse_parc'],
            'traite_par' => Auth::id(),
            'traite_le' => now(),
        ]);

        // Envoyer une notification au créateur de la mission
        $this->notifierCreateurMission($demande);

        return back()->with('success', 'Demande traitée avec succès.');
    }

    /**
     * Déterminer le type de parc selon le rôle de l'utilisateur
     */
    private function getTypeParcFromRole()
    {
        $user = Auth::user();

        if ($user->hasRole('Admin_parc_informatique')) {
            return 'informatique';
        } elseif ($user->hasRole('Admin_parc_auto')) {
            return 'auto';
        } elseif ($user->hasRole('Admin_parc_armement')) {
            return 'armement';
        } elseif ($user->hasRole('Admin_parc_transmission')) {
            return 'transmission';
        } elseif ($user->hasRole('Admin_parc_casernement')) {
            return 'casernement';
        }

        return null;
    }

    /**
     * Envoyer des notifications aux admins des parcs concernés
     */
    private function envoyerNotificationsParcs(Mission $mission, array $parcs)
    {
        // Mapping des types de parcs vers les rôles
        $roleMapping = [
            'informatique' => 'Admin_parc_informatique',
            'auto' => 'Admin_parc_auto',
            'armement' => 'Admin_parc_armement',
            'transmission' => 'Admin_parc_transmission',
            'casernement' => 'Admin_parc_casernement',
        ];

        $parcLabels = [
            'informatique' => 'Parc Informatique',
            'auto' => 'Parc Automobile',
            'armement' => 'Parc Armement',
            'transmission' => 'Parc Transmission',
            'casernement' => 'Parc Casernement',
        ];

        foreach ($parcs as $parc) {
            if (!isset($roleMapping[$parc])) {
                continue;
            }

            $role = $roleMapping[$parc];
            $parcLabel = $parcLabels[$parc] ?? ucfirst($parc);

            // Récupérer tous les admins de ce parc
            $adminsParc = User::role($role)->where('statut', 'A')->get();

            // Compter le nombre de demandes pour ce parc
            $nombreDemandes = $mission->demandes()->where('type_parc', $parc)->count();

            // Créer le message
            $sujet = "🔔 Nouvelle Mission #{$mission->id} - {$parcLabel}";

            $contenu = "Bonjour,\n\n";
            $contenu .= "Une nouvelle mission nécessite votre attention :\n\n";
            $contenu .= "📋 Mission #{$mission->id}\n";
            $contenu .= "👤 Chef de Mission : {$mission->prenom_chef} {$mission->nom_chef}\n";
            $contenu .= "📅 Période : Du {$mission->date_debut->format('d/m/Y')} au {$mission->date_fin->format('d/m/Y')}\n";
            $contenu .= "⏱️ Durée : {$mission->nombre_mois} mois\n";
            $contenu .= "👥 Nombre d'éléments : {$mission->nombre_elements}\n";
            $contenu .= "📦 Nombre de demandes pour votre parc : {$nombreDemandes}\n\n";

            if ($mission->description) {
                $contenu .= "📝 Description : {$mission->description}\n\n";
            }

            $contenu .= "Veuillez consulter les demandes dans la section \"Mes Demandes\" de votre tableau de bord.\n\n";
            $contenu .= "Cordialement,\n";
            $contenu .= "Système de gestion des missions";

            // Envoyer le message à chaque admin du parc
            foreach ($adminsParc as $admin) {
                Message::create([
                    'expediteur_id' => Auth::id(),
                    'destinataire_id' => $admin->id,
                    'sujet' => $sujet,
                    'contenu' => $contenu,
                ]);
            }
        }
    }

    /**
     * Notifier le créateur de la mission quand une demande est traitée
     */
    private function notifierCreateurMission(MissionDemande $demande)
    {
        $mission = $demande->mission;

        // Ne notifier que si la mission a un créateur
        if (!$mission->created_by) {
            return;
        }

        $parcLabels = [
            'informatique' => 'Parc Informatique',
            'auto' => 'Parc Automobile',
            'armement' => 'Parc Armement',
            'transmission' => 'Parc Transmission',
            'casernement' => 'Parc Casernement',
        ];

        $statutLabels = [
            'traite' => '✅ Traitée',
            'livre' => '📦 Livrée',
            'refuse' => '❌ Refusée',
        ];

        $parcLabel = $parcLabels[$demande->type_parc] ?? ucfirst($demande->type_parc);
        $statutLabel = $statutLabels[$demande->statut] ?? $demande->statut;

        $sujet = "🔔 Demande {$statutLabel} - Mission #{$mission->id}";

        $contenu = "Bonjour,\n\n";
        $contenu .= "Une de vos demandes pour la mission #{$mission->id} a été traitée :\n\n";
        $contenu .= "🏢 Parc : {$parcLabel}\n";
        $contenu .= "📦 Objet demandé : {$demande->objet_demande}\n";
        $contenu .= "🔢 Quantité : {$demande->quantite}\n";
        $contenu .= "📊 Nouveau statut : {$statutLabel}\n";
        $contenu .= "👤 Traité par : " . Auth::user()->name . "\n";
        $contenu .= "📅 Date de traitement : " . now()->format('d/m/Y à H:i') . "\n\n";

        if ($demande->reponse_parc) {
            $contenu .= "💬 Réponse du parc :\n{$demande->reponse_parc}\n\n";
        }

        $contenu .= "Vous pouvez consulter les détails complets de la mission dans votre tableau de bord.\n\n";
        $contenu .= "Cordialement,\n";
        $contenu .= "{$parcLabel}";

        Message::create([
            'expediteur_id' => Auth::id(),
            'destinataire_id' => $mission->created_by,
            'sujet' => $sujet,
            'contenu' => $contenu,
        ]);
    }
}
