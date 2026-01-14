<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
                    $user = $request->user();

        // Exclure la route de changement de mot de passe de la vérification
        if ($request->routeIs('password.change') || $request->routeIs('password.update')) {
            return $next($request);
        }

        // Vérifier si l'utilisateur doit changer son mot de passe
        if ($user && $user->must_change_password) {
            return redirect()->route('password.change');
        }
        return $next($request);
    }
}
