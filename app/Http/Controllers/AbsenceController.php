<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsenceController extends Controller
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

    public function store(Request $request)
    {
        $this->checkDoctor();
        
        $request->validate([
            'date' => 'required|date',
        ]);

        $exists = Auth::user()->doctor->absences()->where('date', $request->date)->exists();
        if ($exists) {
            return back()->withErrors(['date' => 'Cette date est déjà bloquée.']);
        }

        Auth::user()->doctor->absences()->create([
            'date' => $request->date,
        ]);

        return back()->with('success', 'Date bloquée avec succès !');
    }

    public function destroy(Absence $absence)
    {
        $this->checkDoctor();
        
        if ($absence->doctor_id !== Auth::user()->doctor->id) {
            abort(403, 'Vous ne pouvez pas supprimer l\'absence d\'un autre médecin.');
        }
        
        $absence->delete();

        return back()->with('success', 'Absence annulée. Les créneaux sont de nouveau libres à cette date.');
    }
}
