<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $permissions = Permission::all();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Consultation des permissions',
        'description' => 'L’utilisateur a consulté la liste des permissions',
    ]);

    return view('admin.permissions.index', compact('permissions'));
}

public function create()
{
    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Accès à la création',
        'description' => 'L’utilisateur a ouvert la page de création d’une permission',
    ]);

    return view('admin.permissions.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|unique:permissions,name',
    ]);

    $permission = Permission::create($validated);

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Création de permission',
        'description' => "L’utilisateur a créé la permission : {$permission->name}",
    ]);

    return to_route('admin.permissions.index')->with('success', 'Permission créée avec succès');
}

public function edit(Permission $permission)
{
    $roles = Role::all();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Édition de permission',
        'description' => "L’utilisateur a ouvert la modification de la permission : {$permission->name}",
    ]);

    return view('admin.permissions.edit', compact('permission', 'roles'));
}

public function update(Request $request, Permission $permission)
{
    $validated = $request->validate([
        'name' => 'required|unique:permissions,name,' . $permission->id,
    ]);

    $oldName = $permission->name;
    $permission->update($validated);

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Mise à jour de permission',
        'description' => "L’utilisateur a mis à jour la permission : {$oldName} → {$permission->name}",
    ]);

    return to_route('admin.permissions.index')->with('success', 'Permission mise à jour avec succès');
}

public function destroy(Permission $permission)
{
    $permissionName = $permission->name;
    $permission->delete();

    Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Suppression de permission',
        'description' => "L’utilisateur a supprimé la permission : {$permissionName}",
    ]);

    return back()->with('error', 'Permission supprimée avec succès');
}

public function assignRole(Request $request, Permission $permission)
{
    $request->validate([
        'roles' => 'required|array',
        'roles.*' => 'string|exists:roles,name',
    ]);

    $assigned = [];
    $skipped = [];

    foreach ($request->roles as $roleName) {
        if ($permission->hasRole($roleName)) {
            $skipped[] = $roleName;
        } else {
            $permission->assignRole($roleName);
            $assigned[] = $roleName;
        }
    }

    if (!empty($assigned)) {
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Attribution de rôle',
            'description' => "L’utilisateur a attribué les rôles [" . implode(', ', $assigned) . "] à la permission : {$permission->name}",
        ]);

        return back()->with('success', 'Rôles attribués : ' . implode(', ', $assigned));
    } else {
        return back()->with('error', 'Tous les rôles sélectionnés sont déjà attribués.');
    }
}

public function removeRole(Permission $permission, Role $role)
{
    if ($permission->hasRole($role)) {
        $permission->removeRole($role);

        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Retrait de rôle',
            'description' => "L’utilisateur a retiré le rôle : {$role->name} de la permission : {$permission->name}",
        ]);

        return back()->with('error', 'Rôle retiré');
    }

    return back()->with('error', 'Permission inexistante ou rôle non associé');
}
}
