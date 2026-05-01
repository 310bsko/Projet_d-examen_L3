<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Création d'un super_admin
        User::factory()->create([
            'name' => 'Super Administrateur',
            'email' => 'superadmin@example.com',
            'role' => 'super_admin'
        ]);

        // Création d'un admin
        User::factory()->create([
            'name' => 'Administrateur',
            'email' => 'admin@example.com',
            'role' => 'admin'
        ]);

        // Création d'un médecin de test spécifique connu
        $doctorUser = User::factory()->create([
            'name' => 'Dr. Dupont (Admin)',
            'email' => 'doc@example.com',
            'role' => 'doctor'
        ]);
        $doctorTest = \App\Models\Doctor::factory()->create([
            'last_name' => 'Dupont',
            'first_name' => 'Jean',
            'email' => 'doc@example.com',
            'user_id' => $doctorUser->id
        ]);
        $doctorTest->availabilities()->createMany([
            ['day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '18:00'], // Lundi
            ['day_of_week' => 2, 'start_time' => '09:00', 'end_time' => '18:00'], // Mardi
            ['day_of_week' => 3, 'start_time' => '09:00', 'end_time' => '12:00'], // Mercredi
            ['day_of_week' => 4, 'start_time' => '09:00', 'end_time' => '18:00'], // Jeudi
            ['day_of_week' => 5, 'start_time' => '09:00', 'end_time' => '17:00'], // Vendredi
        ]);

        // Création d'un patient de test spécifique connu
        $patientUser = User::factory()->create([
            'name' => 'Patient Test',
            'email' => 'patient@example.com',
            'role' => 'patient'
        ]);
        \App\Models\Patient::factory()->create([
            'last_name' => 'Test',
            'first_name' => 'Patient',
            'email' => 'patient@example.com',
            'user_id' => $patientUser->id
        ]);

        // Génération de fausses données en masse (avec création des utilisateurs liés)
        \App\Models\Doctor::factory(5)->create()->each(function ($doctor) {
            $user = User::factory()->create([
                'name' => $doctor->first_name . ' ' . $doctor->last_name,
                'email' => $doctor->email,
                'role' => 'doctor',
            ]);
            $doctor->update(['user_id' => $user->id]);

            // Création de disponibilités (du Lundi au Vendredi)
            $doctor->availabilities()->createMany([
                ['day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '12:00'], // Lundi Matin
                ['day_of_week' => 1, 'start_time' => '14:00', 'end_time' => '18:00'], // Lundi A-m
                ['day_of_week' => 2, 'start_time' => '09:00', 'end_time' => '17:00'], // Mardi
                ['day_of_week' => 3, 'start_time' => '08:00', 'end_time' => '12:00'], // Mercredi
                ['day_of_week' => 4, 'start_time' => '09:00', 'end_time' => '18:00'], // Jeudi
                ['day_of_week' => 5, 'start_time' => '09:00', 'end_time' => '16:00'], // Vendredi
            ]);
        });

        \App\Models\Patient::factory(20)->create()->each(function ($patient) {
            $user = User::factory()->create([
                'name' => $patient->first_name . ' ' . $patient->last_name,
                'email' => $patient->email,
                'role' => 'patient',
            ]);
            $patient->update(['user_id' => $user->id]);
        });
    }
}
