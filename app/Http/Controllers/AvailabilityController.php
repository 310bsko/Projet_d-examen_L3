<?php

namespace App\Http\Controllers;

use App\Models\Availability;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    /**
     * Vérifie que l'utilisateur est un médecin
     */
    private function checkDoctor()
    {
        if (Auth::user()->role !== 'doctor') {
            abort(403, 'Accès réservé aux médecins.');
        }
    }

    /**
     * Affiche les disponibilités du médecin connecté
     */
    public function index()
    {
        $this->checkDoctor();
        
        $availabilities = Auth::user()->doctor->availabilities()
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();
            
        $absences = Auth::user()->doctor->absences()
            ->orderBy('date')
            ->get();
            
        return view('availabilities.index', compact('availabilities', 'absences'));
    }

    /**
     * Ajoute une disponibilité pour le médecin connecté
     */
    public function store(Request $request)
    {
        $this->checkDoctor();
        
        $request->validate([
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        Auth::user()->doctor->availabilities()->create($request->all());

        return back()->with('success', 'Disponibilité ajoutée avec succès !');
    }

    /**
     * Supprime une disponibilité (uniquement si elle appartient au médecin connecté)
     */
    public function destroy(Availability $availability)
    {
        $this->checkDoctor();
        
        if ($availability->doctor_id !== Auth::user()->doctor->id) {
            abort(403, 'Vous ne pouvez pas supprimer la disponibilité d\'un autre médecin.');
        }
        
        $availability->delete();

        return back()->with('success', 'Plage horaire supprimée.');
    }
}
