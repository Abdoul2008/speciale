<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Service;
use App\Models\Message;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Activity;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    // Vérifie si l'utilisateur connecté est un admin
    if (auth()->user()->hasRole('admin')) {
        // Admin peut voir tous les utilisateurs
        $users = User::all();
    } else {
        // Les autres ne voient que ceux qu'ils ont créés
        $users = User::where('created_by', auth()->id())->get();
    }
        $services = Service::all();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Consultation des utilisateurs',
            'description' => "L'utilisateur a consulté la liste des utilisateurs.",
        ]);
        return view('admin.users.index', compact('users', 'services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $services = Service::all();
        return view('admin.users.create', compact('services'));
    }


            public function updatPassword(Request $request)
        {
              $request->validate([
                    'current_password' => 'required',
                    'new_password' => [
                        'required',
                        'confirmed',
                        Password::min(8),
                    ],
                ]);

                $user = User::find(Auth::id()); // Récupère l'utilisateur connecté (avec son ID)

                // Vérifier si le mot de passe actuel est correct
                if (!Hash::check($request->current_password, $user->password)) {
                    return back()->with('error', 'Le mot de passe actuel est incorrect.');
                }

                // Mettre à jour le mot de passe
                $user->password = Hash::make($request->new_password);
                $user->save(); // Alternative à update() qui est tout à fait valide ici
                Activity::create([
                    'user_id' => auth()->id(),
                    'action' => 'Changement de mot de passe',
                    'description' => "L'utilisateur a changé son mot de passe.",
                ]);
                return back()->with('success', 'Mot de passe mis à jour avec succès.');
        }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest  $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'prename' => $data['prename'],
            'service_id' => $data['service'],
            'phone' => $data['phone'],
            'sexe' => $data['sexe'],
            'date' => $data['date'],
            'statut' => $data['statut'],
            'email' => $data['email'],
            // 'password' => Hash::make($data['password']),
            'password' => Hash::make('123456789'), // Mot de passe par défaut
            'created_by' => auth()->id(), // 👈 Important pour la traçabilité
            'must_change_password' => true, // Nouveau champ à ajouter à la migration
        ]);
            // Attribuer automatiquement le rôle "utilisateur"
        $user->assignRole('utilisateur');
    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Création utilisateur',
        'description' => "L'utilisateur a créé un compte pour : {$user->name} {$user->prename}, Email : {$user->email}",
    ]);

    // Notifier l'admin si l'utilisateur qui crée n'est pas admin
    if (!auth()->user()->hasRole('admin')) {
        $admins = User::role('admin')->get();

        foreach ($admins as $admin) {
            Message::create([
                'expediteur_id' => auth()->id(),
                'destinataire_id' => $admin->id,
                'sujet' => '🆕 Nouveau utilisateur créé',
                'contenu' => "L'utilisateur " . auth()->user()->prename . " " . auth()->user()->name .
                            " a créé un nouveau compte utilisateur :\n\n" .
                            "• Nom : {$user->name} {$user->prename}\n" .
                            "• Email : {$user->email}\n" .
                            "• Service : " . ($user->services->nom ?? 'Non défini') . "\n" .
                            "• Statut : " . ($user->statut === 'A' ? 'Actif' : 'Inactif') . "\n\n" .
                            "Date de création : " . now()->format('d/m/Y à H:i'),
            ]);
        }
    }

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function showUser($id)
    {
        $user = User::findOrFail($id);

        // Vérifier l'autorisation
        $this->authorize('view', $user);

        $services = Service::all();
        return view('admin.users.showUser', compact('user', 'services'));
    }

    public function show(User $user)
    {
        // Vérifier l'autorisation
        $this->authorize('view', $user);

        $roles = Role::all();

        // Si admin, toutes les permissions sont disponibles
        if (auth()->user()->hasRole('admin')) {
            $availablePermissions = Permission::all();
        } else {
            // Sinon, seulement les permissions que l'utilisateur possède
            $availablePermissions = auth()->user()->getAllPermissions();
        }

        $permissions = $availablePermissions->groupBy('group_name');

        return view('admin.users.role', compact('user', 'roles', 'permissions'));
    }

    public function toggleStatut(User $user)
{
    // Vérifier l'autorisation
    $this->authorize('toggleStatut', $user);

    $user->statut = $user->statut === 'A' ? 'I' : 'A';
    $user->save();
    Activity::create([
    'user_id' => auth()->id(),
    'action' => 'Changement de statut',
    'description' => "L'utilisateur a modifié le statut de : {$user->name} {$user->prename}",
    ]);
    return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $user = User::findOrFail($id);

    // Vérifier l'autorisation
    $this->authorize('update', $user);

    $services = Service::all();
    return view('admin.users.edit', compact('user','services'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::findOrFail($id);

        // Vérifier l'autorisation
        $this->authorize('update', $user);

        $user->update([
            'name'     => $request->name,
            'prename'  => $request->prename,
            'service_id'  => $request->service,
            'phone'    => $request->phone,
            'sexe'     => $request->sexe,
            'date'     => $request->date,
            'statut'   => $request->statut,
            'email'    => $request->email,
            'created_by' => auth()->id(), // 👈 Important pour la traçabilité
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => bcrypt($request->password),
            ]);
        }

        return back()->with('success', 'Profil mis à jour avec succès.');
    }


            public function updateProfile(Request $request)
        {
            $user = User::find(Auth::id());

                $request->validate([
                    'photoUser' => 'nullable|image|max:2048',
                    'fonction' => 'nullable|string|max:255',
                    'adresse' => 'nullable|string|max:255',
                    'ville' => 'nullable|string|max:255',
                    'secteur' => 'nullable|string|max:255',
                    'Npren' => 'nullable|string|max:255',
                    'phone1' => 'nullable|string|max:20',
                    'phone2' => 'nullable|string|max:20',
                ]);

                if ($request->hasFile('photoUser')) {
                    $file = $request->file('photoUser');
                    $filename = time() . '_' . $file->getClientOriginalName();

                    // Supprimer l'ancienne photo s'il y en a une
                    if ($user->photoUser && Storage::exists('public/photos/' . $user->photoUser)) {
                        Storage::delete('public/photos/' . $user->photoUser);
                    }

                    $file->storeAs('public/photos', $filename);
                    $user->photoUser = $filename;
                }

                // Mise à jour des autres champs
                $user->fonction = $request->input('fonction');
                $user->adresse = $request->input('adresse');
                $user->ville = $request->input('ville');
                $user->secteur = $request->input('secteur');
                $user->Npren = $request->input('Npren');
                $user->phone1 = $request->input('phone1');
                $user->phone2 = $request->input('phone2');

                $user->save();
                Activity::create([
                    'user_id' => auth()->id(),
                    'action' => 'Mise à jour de profil',
                    'description' => "L'utilisateur a mis à jour ses informations personnelles.",
                ]);
            return back()->with('success', 'Profil mis à jour avec succès.');
        }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Vérifier l'autorisation
        $this->authorize('delete', $user);

        if($user->hasRole('admin')){
            return back()->with('success', 'Tu est admin?');
        }
        $user->delete();
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Suppression utilisateur',
            'description' => "L'utilisateur a supprimé le compte de : {$user->name} {$user->prename}",
        ]);
        return back()->with('error', 'Utilisateur supprimer avec succès?');

    }

    public function assignRole(Request $request, User $user)
    {
        // Vérifier l'autorisation
        $this->authorize('assignRole', $user);

        $validated = $request->validate([
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,name',
        ]);

        foreach ($validated['roles'] as $roleName) {
            if (!$user->hasRole($roleName)) {
                $user->assignRole($roleName);
            }
        }
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Attribution de rôle',
            'description' => "L'utilisateur a attribué les rôles : " . implode(', ', $validated['roles']) . " à {$user->name} {$user->prename}",
        ]);
        return back()->with('success', 'Rôles assignés avec succès.');
    }



    public function removeRole(User $user, Role $role)
    {
        // Vérifier l'autorisation
        $this->authorize('removeRole', $user);

        if($user->hasRole($role)){
            $user->removeRole($role);
            return back()->with('error', 'Role retirer');
        }
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Retrait de rôle',
            'description' => "L'utilisateur a retiré le rôle {$role->name} de {$user->name} {$user->prename}",
        ]);
        return back()->with('error', 'Permissions n\'existe pas');
    }

    public function givePermission(Request $request, User $user)
{
    // Vérifier l'autorisation
    $this->authorize('givePermission', $user);

    $validated = $request->validate([
        'permissions' => 'required|array',
        'permissions.*' => 'exists:permissions,name',
    ]);

    // Si l'utilisateur n'est pas admin, vérifier qu'il possède les permissions qu'il veut assigner
    if (!auth()->user()->hasRole('admin')) {
        $userPermissions = auth()->user()->getAllPermissions()->pluck('name')->toArray();

        foreach ($validated['permissions'] as $permissionName) {
            if (!in_array($permissionName, $userPermissions)) {
                return back()->with('error', "Vous ne pouvez pas assigner la permission '{$permissionName}' car vous ne la possédez pas.");
            }
        }
    }

    foreach ($validated['permissions'] as $permissionName) {
        if (!$user->hasPermissionTo($permissionName)) {
            $user->givePermissionTo($permissionName);
        }
    }
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Attribution de permissions',
            'description' => "L'utilisateur a attribué les permissions : " . implode(', ', $validated['permissions']) . " à {$user->name} {$user->prename}",
        ]);
    return back()->with('success', 'Permissions assignées avec succès.');
}


    // public function givePermission(Request $request, User $user)
    // {
    //     if($user->hasPermissionTo($request->permission)){
    //         return back()->with('error', 'Permissions existe deja');
    //     }
    //     $user->givePermissionTo($request->permission);
    //     return back()->with('success', 'Permissions Ajouter');
    // }

    public function revokePermission(User $user, Permission $permission)
    {
        // Vérifier l'autorisation
        $this->authorize('revokePermission', $user);

        if($user->hasPermissionTo($permission)){
            $user->revokePermissionTo($permission);
            return back()->with('error', 'Permissions retirer');
        }
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Retrait de permissions',
            'description' => "L'utilisateur a retiré des permissions de {$user->name} {$user->prename}",
        ]);
        return back()->with('error', 'Permissions n\'existe pas');

    }
    public function revokeMultiplePermissions(Request $request, User $user)
{
    // Vérifier l'autorisation
    $this->authorize('revokePermission', $user);

    $request->validate([
        'permissions' => 'required|array',
        'permissions.*' => 'exists:permissions,id',
    ]);

    foreach ($request->permissions as $permissionId) {
        $permission = \Spatie\Permission\Models\Permission::findById($permissionId);
        $user->revokePermissionTo($permission);
    }
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Retrait de permissions',
            'description' => "L'utilisateur a retiré des permissions de {$user->name} {$user->prename}",
        ]);
    return back()->with('success', 'Permissions retirées avec succès.');
}

}
