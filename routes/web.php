<?php
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (\Illuminate\Support\Facades\Auth::check()) {
        $user = \Illuminate\Support\Facades\Auth::user();
        if (in_array($user->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('appointments.index');
    }
    return redirect()->route('login');
});

// Routes d'Authentification
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route publique pour afficher le profil médical (Doctolib-like)
Route::get('/doctor/{doctor}', [\App\Http\Controllers\DoctorProfileController::class, 'show'])->name('doctor.show');

// Routes utilisateurs connectés (patient + médecin) - affichage adapté selon le rôle
Route::middleware('auth')->group(function () {
    // Liste des RDV (affichage différent patient/médecin dans la vue et contrôleur)
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    
    // Prise de RDV - accessible à tous mais le contrôleur vérifie + la vue masque le bouton aux médecins
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    
    // Actions sur les RDV (accept/reject) - contrôleur vérifie le rôle médecin
    Route::post('/appointments/{appointment}/accept', [AppointmentController::class, 'accept'])->name('appointments.accept');
    Route::post('/appointments/{appointment}/reject', [AppointmentController::class, 'reject'])->name('appointments.reject');
    
    // Agenda du médecin - contrôleur vérifie que c'est bien son agenda
    Route::get('/agenda/{doctor_id}', [AppointmentController::class, 'agenda'])->name('appointments.agenda');

    // Gestion des disponibilités et absences - contrôleur vérifie rôle médecin
    Route::get('/availabilities', [\App\Http\Controllers\AvailabilityController::class, 'index'])->name('availabilities.index');
    Route::post('/availabilities', [\App\Http\Controllers\AvailabilityController::class, 'store'])->name('availabilities.store');
    Route::delete('/availabilities/{availability}', [\App\Http\Controllers\AvailabilityController::class, 'destroy'])->name('availabilities.destroy');
    Route::post('/absences', [\App\Http\Controllers\AbsenceController::class, 'store'])->name('absences.store');
    Route::delete('/absences/{absence}', [\App\Http\Controllers\AbsenceController::class, 'destroy'])->name('absences.destroy');
});

// =============================================================================
// ROUTES ADMIN (tableau de bord et statistiques)
// =============================================================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Routes Super Admin uniquement (gestion des comptes admin)
Route::middleware(['auth', 'super_admin'])->prefix('admin/users')->name('admin.users.')->group(function () {
    Route::get('/', [UserManagementController::class, 'index'])->name('index');
    Route::get('/create', [UserManagementController::class, 'create'])->name('create');
    Route::post('/', [UserManagementController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
});