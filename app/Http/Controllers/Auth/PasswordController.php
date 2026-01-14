<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

        public function showChangeForm()
{
    return view('auth.change');
}

public function updatePassword(Request $request)
{
    $validated = $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|string|min:8|confirmed',
    ]);

    $user = $request->user();

    // Vérifie d'abord le mot de passe actuel
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect']);
    }

    // Met à jour avec forceFill() pour contourner $fillable
    $user->forceFill([
        'password' => Hash::make($validated['new_password']),
        'must_change_password' => false,
        // 'password_changed_at' => now(), // Optionnel: date du changement
    ])->save();

    // Déconnecte l'utilisateur et le reconnecte avec le nouveau mot de passe
    auth()->logout();
    auth()->login($user);
        Activity::create([
            'user_id' => auth()->id(),
            'action' => 'Connexion',
            'description' => 'L’utilisateur a changer son mot de passe',
        ]);
    return redirect()->route('dashboard')
         ->with('success', 'Votre mot de passe a été mis à jour avec succès');
}

}
