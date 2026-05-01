<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';
    protected $description = 'Créer un utilisateur admin';

    public function handle(): void
    {
        $email = 'admin@example.com';
        
        User::where('email', $email)->delete();
        
        $user = User::create([
            'name' => 'Administrateur',
            'email' => $email,
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        
        $this->info("Admin créé avec succès !");
        $this->info("Email: $email");
        $this->info("Mot de passe: password");
    }
}
