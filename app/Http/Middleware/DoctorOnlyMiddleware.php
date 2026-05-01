<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DoctorOnlyMiddleware
{
    /**
     * Bloque tout accès sauf aux médecins
     * Pour les routes de gestion du planning médical
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        if (!$user || $user->role !== 'doctor') {
            abort(403, 'Accès réservé aux médecins uniquement.');
        }

        return $next($request);
    }
}
