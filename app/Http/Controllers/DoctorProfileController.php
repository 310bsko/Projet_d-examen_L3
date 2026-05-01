<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DoctorProfileController extends Controller
{
    public function show(Request $request, Doctor $doctor)
    {
        $selectedDate = $request->query('date', now()->format('Y-m-d'));
        $carbonDate = Carbon::parse($selectedDate);
        $dayOfWeek = $carbonDate->dayOfWeek; // 0=Dimanche, 1=Lundi...

        $availableSlots = [];

        // Vérification des absences
        $isAbsent = $doctor->absences()->where('date', $selectedDate)->exists();

        if (!$isAbsent) {
            // Récupérer les disponibilités du médecin (de la Phase 5)
            $doctorAvailabilities = $doctor->availabilities()->where('day_of_week', $dayOfWeek)->get();

            $existingAppointments = Appointment::where('doctor_id', $doctor->id)
                ->whereDate('start_at', $selectedDate)
                ->get();

            foreach ($doctorAvailabilities as $avail) {
                $currentSlot = Carbon::parse($selectedDate . ' ' . $avail->start_time);
                $endTime     = Carbon::parse($selectedDate . ' ' . $avail->end_time);
                
                while ($currentSlot->lt($endTime)) {
                    $slotEnd = $currentSlot->copy()->addMinutes(30);
                    
                    if ($slotEnd->gt($endTime)) break;
                    
                    $conflict = $existingAppointments->contains(function ($appointment) use ($currentSlot, $slotEnd) {
                        if ($appointment->status === 'refusé') return false;

                        $appStart = Carbon::parse($appointment->start_at);
                        $appEnd   = Carbon::parse($appointment->end_at);
                        
                        return $currentSlot->lt($appEnd) && $slotEnd->gt($appStart);
                    });

                    if (!$conflict && $currentSlot->gt(now())) {
                        $availableSlots[] = $currentSlot->format('H:i');
                    }
                    
                    $currentSlot->addMinutes(30);
                }
            }
            sort($availableSlots);
        }

        return view('doctor.show', compact('doctor', 'selectedDate', 'availableSlots', 'carbonDate', 'isAbsent'));
    }
}
