<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Détermine si l'utilisateur peut voir la liste des utilisateurs.
     * Admin voit tous les utilisateurs, les autres voient uniquement ceux qu'ils ont créés.
     */
    public function viewAny(User $user)
    {
        // Tous les utilisateurs authentifiés peuvent accéder à la liste
        // mais le filtrage se fait dans le contrôleur
        return true;
    }

    /**
     * Détermine si l'utilisateur peut voir un utilisateur spécifique.
     * Admin peut voir tous les utilisateurs
     * Les autres peuvent voir seulement :
     * - Eux-mêmes
     * - Les utilisateurs qu'ils ont créés
     */
    public function view(User $user, User $model)
    {
        // Admin peut voir tous les utilisateurs
        if ($user->hasRole('admin')) {
            return true;
        }

        // L'utilisateur peut voir son propre profil
        if ($user->id === $model->id) {
            return true;
        }

        // L'utilisateur peut voir les comptes qu'il a créés
        if ($model->created_by === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Détermine si l'utilisateur peut modifier un utilisateur.
     * Admin peut modifier tous les utilisateurs
     * Les autres peuvent modifier :
     * - Eux-mêmes
     * - Les utilisateurs qu'ils ont créés
     */
    public function update(User $user, User $model)
    {
        // Admin peut modifier tous les utilisateurs
        if ($user->hasRole('admin')) {
            return true;
        }

        // L'utilisateur peut modifier son propre profil
        if ($user->id === $model->id) {
            return true;
        }

        // L'utilisateur peut modifier les comptes qu'il a créés
        if ($model->created_by === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Détermine si l'utilisateur peut supprimer un utilisateur.
     * Admin peut supprimer les utilisateurs (sauf autres admins)
     * Les autres peuvent supprimer les utilisateurs qu'ils ont créés
     */
    public function delete(User $user, User $model)
    {
        // Ne peut pas supprimer soi-même
        if ($user->id === $model->id) {
            return false;
        }

        // Ne peut pas supprimer un admin
        if ($model->hasRole('admin')) {
            return false;
        }

        // Admin peut supprimer
        if ($user->hasRole('admin')) {
            return true;
        }

        // L'utilisateur peut supprimer les comptes qu'il a créés
        if ($model->created_by === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Détermine si l'utilisateur peut changer le statut d'un utilisateur.
     */
    public function toggleStatut(User $user, User $model)
    {
        // Même règles que update
        return $this->update($user, $model);
    }

    /**
     * Détermine si l'utilisateur peut assigner des rôles.
     * Seul l'admin peut assigner des rôles.
     */
    public function assignRole(User $user)
    {
        return $user->hasRole('admin');
    }

    /**
     * Détermine si l'utilisateur peut retirer des rôles.
     * Seul l'admin peut retirer des rôles.
     */
    public function removeRole(User $user)
    {
        return $user->hasRole('admin');
    }

    /**
     * Détermine si l'utilisateur peut donner des permissions.
     * Admin peut donner toutes les permissions.
     * Les autres peuvent donner uniquement les permissions qu'ils possèdent.
     */
    public function givePermission(User $user, User $model)
    {
        // Admin peut donner toutes les permissions
        if ($user->hasRole('admin')) {
            return true;
        }

        // Les autres peuvent donner des permissions aux utilisateurs qu'ils ont créés
        if ($model->created_by === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Détermine si l'utilisateur peut révoquer des permissions.
     * Admin peut révoquer toutes les permissions.
     * Les autres peuvent révoquer des permissions aux utilisateurs qu'ils ont créés.
     */
    public function revokePermission(User $user, User $model)
    {
        // Admin peut révoquer toutes les permissions
        if ($user->hasRole('admin')) {
            return true;
        }

        // Les autres peuvent révoquer des permissions aux utilisateurs qu'ils ont créés
        if ($model->created_by === $user->id) {
            return true;
        }

        return false;
    }
}
