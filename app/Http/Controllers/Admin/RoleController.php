<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    $roles = Role::whereNotIn('name', ['admin'])->get();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Consultation des rôles',
        'description' => "L'utilisateur a consulté la liste des rôles.",
    ]);

    return view('admin.roles.index', compact('roles'));
}

public function create()
{
    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Accès à la création de rôle',
        'description' => "L'utilisateur a ouvert la page de création d’un rôle.",
    ]);

    return view('admin.roles.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'min:3', 'unique:roles,name'],
    ]);

    $role = Role::create($validated);

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Création de rôle',
        'description' => "L'utilisateur a créé le rôle : {$role->name}",
    ]);

    return to_route('admin.roles.index')->with('success', 'Rôle créé avec succès');
}

public function edit(Role $role)
{
    $permissions = Permission::all();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Édition de rôle',
        'description' => "L'utilisateur a ouvert la modification du rôle : {$role->name}",
    ]);

    return view('admin.roles.edit', compact('role', 'permissions'));
}

public function update(Request $request, Role $role)
{
    $validated = $request->validate([
        'name' => ['required', 'min:3', 'unique:roles,name,' . $role->id],
    ]);

    $ancienNom = $role->name;
    $role->update($validated);

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Mise à jour de rôle',
        'description' => "L'utilisateur a modifié le rôle : {$ancienNom} → {$role->name}",
    ]);

    return to_route('admin.roles.index')->with('success', 'Rôle mis à jour avec succès');
}

public function destroy(Role $role)
{
    $roleName = $role->name;
    $role->delete();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Suppression de rôle',
        'description' => "L'utilisateur a supprimé le rôle : {$roleName}",
    ]);

    return back()->with('error', 'Rôle supprimé avec succès');
}

public function givePermission(Request $request, Role $role)
{
    $validated = $request->validate([
        'permissions' => ['required', 'array'],
        'permissions.*' => ['string', 'exists:permissions,name'],
    ]);

    $added = 0;
    $ajoutees = [];

    foreach ($validated['permissions'] as $permissionName) {
        if (!$role->hasPermissionTo($permissionName)) {
            $role->givePermissionTo($permissionName);
            $ajoutees[] = $permissionName;
            $added++;
        }
    }

    if ($added > 0) {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Attribution de permissions',
            'description' => "L'utilisateur a attribué les permissions [" . implode(', ', $ajoutees) . "] au rôle : {$role->name}",
        ]);
        return back()->with('success', "$added permission(s) attribuée(s) avec succès.");
    }

    return back()->with('info', 'Toutes les permissions sélectionnées sont déjà attribuées.');
}

public function revokePermission(Role $role, Permission $permission)
{
    if ($role->hasPermissionTo($permission)) {
        $role->revokePermissionTo($permission);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Retrait de permission',
            'description' => "L'utilisateur a retiré la permission : {$permission->name} du rôle : {$role->name}",
        ]);

        return back()->with('error', 'Permission retirée');
    }

    return back()->with('error', 'Permission inexistante ou non associée au rôle');
}
}
