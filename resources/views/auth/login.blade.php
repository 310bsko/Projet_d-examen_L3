@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-10 bg-white rounded-3xl shadow-xl shadow-gray-200/50 p-8 border border-gray-100">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Bienvenue</h1>
        <p class="text-gray-500 mt-2">Connectez-vous à votre espace personnel.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Adresse E-mail</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('email') border-red-500 @enderror">
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Mot de passe</label>
            <input type="password" name="password" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
        </div>

        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5">
            Se Connecter
        </button>
    </form>
    
    <div class="mt-6 text-center text-sm text-gray-500">
        Pas encore de compte ? <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">S'inscrire</a>
    </div>
</div>
@endsection
