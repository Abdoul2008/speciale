<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Activity;
use App\Models\UserLogin;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        // Activity::create([
        //     'user_id' => auth()->id(),
        //     'action' => 'Connexion',
        //     'description' => 'L’utilisateur s’est déconnecté à la plateforme',
        // ]);
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authentifie d'abord
        $request->authenticate();
    
        // Récupère l'utilisateur authentifié
        $user = Auth::user();
                UserLogin::create([
                    'user_id' => auth()->id(),
                    'logged_in_at' => now(),
                ]);
        // Vérifie si le compte est inactif
        if ($user->statut === 'I') {
            Auth::logout(); // déconnexion
    
            return redirect()->route('login')->withErrors([
                'email' => 'Votre compte est inactif. Veuillez contacter un administrateur.',
            ]);
        }
    
        // Si tout va bien, on régénère la session
        $request->session()->regenerate();
        Activity::create([
        'user_id' => auth()->id(),
        'action' => 'Connexion',
        'description' => 'L’utilisateur s’est connecté à la plateforme',
]);
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
