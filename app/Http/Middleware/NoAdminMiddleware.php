<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NoAdminMiddleware
{
    /**
     * Bloque l'accès aux utilisateurs avec rôle admin/super_admin
     * Utilisé pour les routes patient/doctor uniquement
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        if ($user && in_array($user->role, ['admin', 'super_admin'])) {
            abort(403, 'Les administrateurs ne peuvent pas prendre de rendez-vous. Ils doivent utiliser le tableau de bord admin.');
        }

        return $next($request);
    }
}
