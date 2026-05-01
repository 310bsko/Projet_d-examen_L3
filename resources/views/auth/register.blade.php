@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white rounded-3xl shadow-xl shadow-gray-200/50 p-8 border border-gray-100">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Inscription</h1>
        <p class="text-gray-500 mt-2">Créez votre profil (Patient ou Médecin).</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf
        
        <!-- Type de compte -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Je suis un...</label>
            <div class="flex gap-4">
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="role" value="patient" class="peer sr-only" checked>
                    <div class="p-4 rounded-xl border-2 peer-checked:border-blue-500 peer-checked:bg-blue-50 text-center font-bold text-gray-600 peer-checked:text-blue-700 transition-all shadow-sm">
                        👨‍⚕️ Patient
                    </div>
                </label>
                <label class="flex-1 cursor-pointer">
                    <input type="radio" name="role" value="doctor" class="peer sr-only">
                    <div class="p-4 rounded-xl border-2 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 text-center font-bold text-gray-600 peer-checked:text-indigo-700 transition-all shadow-sm">
                        🩺 Médecin
                    </div>
                </label>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Prénom</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all @error('first_name') border-red-500 @enderror">
                @error('first_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nom de famille</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all @error('last_name') border-red-500 @enderror">
                @error('last_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Téléphone</label>
            <input type="text" name="phone_number" value="{{ old('phone_number') }}" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Adresse E-mail</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all @error('email') border-red-500 @enderror">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe</label>
                <input type="password" name="password" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all @error('password') border-red-500 @enderror">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
            </div>
        </div>

        <!-- Section spécifique au Médecin (Cachée par défaut) -->
        <div id="doctor-fields" class="hidden space-y-4 mt-6 p-6 border-2 border-indigo-100 rounded-2xl bg-indigo-50/50">
            <h3 class="font-bold text-indigo-800 text-sm uppercase tracking-wide flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                Informations de votre Cabinet
            </h3>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Spécialité Principale</label>
                <input type="text" name="specialty" placeholder="Ex: Cardiologue, Chirurgien-dentiste..." value="{{ old('specialty') }}" class="w-full rounded-xl border-gray-300 bg-white py-3 px-4 focus:ring-2 focus:ring-indigo-500 transition-all">
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ville</label>
                    <input type="text" name="city" placeholder="Ex: Paris" value="{{ old('city') }}" class="w-full rounded-xl border-gray-300 bg-white py-3 px-4 focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Adresse</label>
                    <input type="text" name="address" placeholder="Ex: 15 rue de la Santé" value="{{ old('address') }}" class="w-full rounded-xl border-gray-300 bg-white py-3 px-4 focus:ring-2 focus:ring-indigo-500 transition-all">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Courte Présentation / Biographie</label>
                <textarea name="bio" rows="3" placeholder="Présentez brièvement vos compétences, votre parcours..." class="w-full rounded-xl border-gray-300 bg-white py-3 px-4 focus:ring-2 focus:ring-indigo-500 transition-all">{{ old('bio') }}</textarea>
            </div>
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5">
            Créer mon compte
        </button>
    </form>
    
    <div class="mt-6 text-center text-sm text-gray-500">
        Déjà un compte ? <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:underline">Se Connecter</a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const radios = document.querySelectorAll('input[name="role"]');
        const docFields = document.getElementById('doctor-fields');
        
        function updateFields() {
            const selected = document.querySelector('input[name="role"]:checked');
            if(selected && selected.value === 'doctor') {
                docFields.classList.remove('hidden');
            } else {
                docFields.classList.add('hidden');
            }
        }
        
        radios.forEach(r => r.addEventListener('change', updateFields));
        updateFields(); // Run on init
    });
</script>
@endsection
