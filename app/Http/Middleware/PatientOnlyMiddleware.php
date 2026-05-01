<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PatientOnlyMiddleware
{
    /**
     * Bloque tout accès sauf aux patients
     * Pour les routes de prise de rendez-vous
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        if (!$user || $user->role !== 'patient') {
            abort(403, 'Accès réservé aux patients uniquement. Les médecins ne peuvent pas prendre de rendez-vous.');
        }

        return $next($request);
    }
}
