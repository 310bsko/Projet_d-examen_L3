@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-6">
    <!-- Fil d'ariane -->
    <nav class="mb-6 text-sm text-gray-500 font-medium">
        <a href="/" class="hover:text-blue-600 transition-colors">Accueil</a>
        <span class="mx-2">/</span>
        <span class="text-gray-900">Dr. {{ $doctor->last_name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Gauche: Informations du Médecin -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 flex flex-col md:flex-row gap-8">
                <!-- Avatar -->
                <div class="w-32 h-32 md:w-40 md:h-40 rounded-full bg-gradient-to-br from-indigo-100 to-blue-200 flex items-center justify-center text-indigo-700 font-bold text-5xl border-4 border-white shadow-xl shrink-0">
                    {{ substr($doctor->last_name, 0, 1) }}
                </div>
                <!-- Infos principales -->
                <div class="flex-1">
                    <div class="flex items-start justify-between">
                        <div>
                            <h1 class="text-3xl font-extrabold text-gray-900 mb-1">Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</h1>
                            <p class="text-lg text-blue-600 font-bold mb-4">{{ $doctor->specialty ?? 'Médecin Généraliste' }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex items-start gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-gray-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <p class="font-medium">
                                {{ $doctor->address ?? '123 Avenue de la Santé' }}<br>
                                {{ $doctor->city ?? 'Plateforme Médicale' }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3 text-gray-600">
                            <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <p class="font-medium">{{ $doctor->phone ?? 'Non renseigné' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Présentation -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4 border-b border-gray-100 pb-3">Présentation</h3>
                <p class="text-gray-600 leading-relaxed font-medium">
                    {{ $doctor->bio ?? 'Ce praticien n\'a pas encore rédigé de présentation de son cabinet.' }}
                </p>
            </div>
        </div>

        <!-- Droite: Widget de Prise de RDV -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 p-6 sticky top-24">
                <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Prendre rendez-vous
                </h3>

                @auth
                    @if(Auth::user()->role === 'patient')
                        <!-- Navigation des dates -->
                        <div class="mb-6 flex items-center justify-between bg-gray-50 p-2 rounded-xl border border-gray-200">
                            <a href="{{ route('doctor.show', ['doctor' => $doctor->id, 'date' => $carbonDate->copy()->subDay()->format('Y-m-d')]) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-white rounded-lg transition-all shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            </a>
                            <div class="text-center">
                                <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider">{{ \Carbon\Carbon::parse($selectedDate)->locale('fr_FR')->dayName }}</span>
                                <span class="block text-sm font-extrabold text-gray-900">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }}</span>
                            </div>
                            <a href="{{ route('doctor.show', ['doctor' => $doctor->id, 'date' => $carbonDate->copy()->addDay()->format('Y-m-d')]) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-white rounded-lg transition-all shadow-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                        
                        <!-- Formulaire d'enregistrement -->
                        <form action="{{ route('appointments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="doctor_id" value="{{ $doctor->id }}">
                            <input type="hidden" name="patient_id" value="{{ Auth::user()->patient->id }}">
                            <input type="hidden" name="date" value="{{ $selectedDate }}">

                            <div class="mb-6">
                                <p class="text-sm font-bold text-gray-700 mb-3 text-center">Créneaux disponibles</p>
                                
                                @if(isset($isAbsent) && $isAbsent)
                                    <div class="bg-red-50 text-red-800 text-sm font-medium p-4 rounded-xl text-center border border-red-200">
                                        Le praticien est exceptionnellement absent ou en congé à cette date.
                                    </div>
                                @elseif(empty($availableSlots))
                                    <div class="bg-amber-50 text-amber-800 text-sm font-medium p-4 rounded-xl text-center border border-amber-100">
                                        Aucun créneau libre à cette date.
                                    </div>
                                @else
                                    <div class="grid grid-cols-3 gap-2 max-h-64 overflow-y-auto pr-1 custom-scrollbar">
                                        @foreach($availableSlots as $time)
                                            <label class="cursor-pointer relative">
                                                <input type="radio" name="time_slot" value="{{ $time }}" required class="peer sr-only">
                                                <div class="text-center font-bold text-sm bg-blue-50 text-blue-700 py-2.5 rounded-lg border border-blue-100 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-700 peer-checked:shadow-inner hover:bg-blue-100 transition-all">
                                                    {{ $time }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div class="mt-6">
                                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5">
                                            Confirmer le Rendez-vous
                                        </button>
                                        <p class="text-xs text-center text-gray-400 mt-3 font-medium">Une validation du praticien sera requise.</p>
                                    </div>
                                @endif
                            </div>
                        </form>
                    @elseif(Auth::user()->role === 'doctor')
                        <div class="bg-indigo-50 text-indigo-800 text-sm font-medium p-4 rounded-xl text-center border border-indigo-100">
                            <p class="mb-2">Vous êtes connecté en tant que praticien.</p>
                            <p class="text-xs text-indigo-600">Les médecins ne peuvent pas prendre de rendez-vous via cette interface.</p>
                        </div>
                    @endif
                @else
                    <!-- Non Connecté -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <p class="text-gray-600 font-medium mb-6">Connectez-vous pour accéder à l'agenda de ce praticien.</p>
                        <a href="{{ route('login') }}" class="block w-full bg-gray-900 hover:bg-black text-white font-bold py-3 rounded-xl shadow-md transition-all">
                            Se connecter
                        </a>
                        <p class="mt-4 text-sm text-gray-500">Nouveau sur la plateforme ? <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline">S'inscrire</a></p>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>
@endsection
