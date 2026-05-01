<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        // 1. Si c'est un Patient, il ne voit que ses rendez-vous
        if ($user->role === 'patient') {
            $appointments = Appointment::with(['doctor', 'patient'])
                ->where('patient_id', $user->patient->id)
                ->orderBy('start_at', 'desc')
                ->get();
        // 2. Si c'est un Médecin, il ne voit que son planning
        } elseif ($user->role === 'doctor') {
            $appointments = Appointment::with(['doctor', 'patient'])
                ->where('doctor_id', $user->doctor->id)
                ->orderBy('start_at', 'asc')
                ->get();
        // 3. Cas général (ex: admin)
        } else {
            $appointments = Appointment::with(['doctor', 'patient'])->orderBy('start_at', 'desc')->get();
        }

        return view('appointments.index', compact('appointments'));
    }

    public function create(Request $request)
    {
        $doctors = Doctor::all();
        
        // La page "create" devient désormais un simple annuaire (Doctolib-like)
        return view('appointments.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'doctor_id'  => 'required|exists:doctors,id',
            'patient_id' => 'required|exists:patients,id',
            'date'       => 'required|date',
            'time_slot'  => 'required|date_format:H:i',
        ]);

        $user = \Illuminate\Support\Facades\Auth::user();

        // 🔒 SÉCURITÉ : Un patient ne peut créer un RDV que pour LUI-MÊME
        // Un médecin ne devrait jamais passer par cette méthode (middleware doctor_only)
        if ($user->role === 'patient') {
            // Force le patient_id à être celui du user connecté (évite la manipulation)
            $validatedData['patient_id'] = $user->patient->id;
        } else {
            abort(403, 'Seuls les patients peuvent prendre des rendez-vous.');
        }

        $start = \Carbon\Carbon::parse($validatedData['date'] . ' ' . $validatedData['time_slot']);
        $end   = $start->copy()->addMinutes(30);

        // 🔒 ANTI-COLLISION MÉDECIN : Vérifie si le créneau est libre chez ce médecin
        $doctorConflict = Appointment::where('doctor_id', $validatedData['doctor_id'])
            ->where('status', '!=', 'refusé')
            ->where(function ($query) use ($start, $end) {
                $query->where('start_at', '<', $end)
                      ->where('end_at', '>', $start);
            })->exists();

        if ($doctorConflict) {
            return back()
                ->with('error', '🚫 Ce créneau vient tout juste d\'être pris. Veuillez en choisir un autre.')
                ->withInput();
        }

        // 🔒 ANTI-COLLISION PATIENT : Vérifie si le patient a déjà un RDV à cette heure
        $patientConflict = Appointment::where('patient_id', $validatedData['patient_id'])
            ->where('status', '!=', 'refusé') // Les RDV refusés ne bloquent pas
            ->where(function ($query) use ($start, $end) {
                $query->where('start_at', '<', $end)
                      ->where('end_at', '>', $start);
            })->exists();

        if ($patientConflict) {
            return back()
                ->with('error', '🚫 Vous avez déjà un rendez-vous à cette heure. Veuillez choisir un autre créneau.')
                ->withInput();
        }

        Appointment::create([
            'doctor_id'  => $validatedData['doctor_id'],
            'patient_id' => $validatedData['patient_id'],
            'start_at'   => $start,
            'end_at'     => $end,
            'status'     => 'en attente' // Par défaut, le RDV doit être accepté par le docteur !
        ]);

        return redirect()->route('appointments.index')->with('success', 'Votre demande de rendez-vous a été envoyée ! Le médecin doit maintenant la valider.');
    }

    // Actions exclusives Médecin
    public function accept(Appointment $appointment)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->role !== 'doctor' || $appointment->doctor_id !== $user->doctor->id) abort(403);
        
        $appointment->update(['status' => 'confirmé']);
        return back()->with('success', 'Rendez-vous accepté !');
    }

    public function reject(Appointment $appointment)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->role !== 'doctor' || $appointment->doctor_id !== $user->doctor->id) abort(403);
        
        $appointment->update(['status' => 'refusé']);
        return back()->with('success', 'Rendez-vous refusé.');
    }

    public function agenda(Request $request, $doctor_id)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if ($user->role !== 'doctor' || $user->doctor->id != $doctor_id) {
            abort(403, 'Accès non autorisé. Seul le praticien peut consulter son agenda journalier privé.');
        }

        $doctor = Doctor::findOrFail($doctor_id);
        
        // Par défaut on affiche aujourd'hui, sinon la date choisie en paramètre GET
        $date = $request->query('date', \Carbon\Carbon::today()->format('Y-m-d'));

        // On récupère les rendez-vous du médecin pour cette date, triés par heure
        $appointments = Appointment::with('patient')
            ->where('doctor_id', $doctor_id)
            ->whereDate('start_at', $date)
            ->orderBy('start_at')
            ->get();

        return view('appointments.agenda', compact('doctor', 'date', 'appointments'));
    }
}
