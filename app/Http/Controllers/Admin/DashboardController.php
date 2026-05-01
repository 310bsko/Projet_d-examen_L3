<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_doctors' => Doctor::count(),
            'total_patients' => Patient::count(),
            'total_appointments' => Appointment::count(),
            'today_appointments' => Appointment::whereDate('start_at', Carbon::today())->count(),
            'pending_appointments' => Appointment::where('status', 'en attente')->count(),
            'confirmed_appointments' => Appointment::where('status', 'confirmé')->count(),
            'cancelled_appointments' => Appointment::where('status', 'refusé')->count(),
        ];

        $recent_appointments = Appointment::with(['doctor', 'patient'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $recent_doctors = Doctor::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recent_patients = Patient::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Statistiques des rendez-vous par mois (12 derniers mois)
        $appointments_by_month = Appointment::selectRaw('DATE_FORMAT(start_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('start_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        return view('admin.dashboard', compact(
            'stats',
            'recent_appointments',
            'recent_doctors',
            'recent_patients',
            'appointments_by_month'
        ));
    }
}
