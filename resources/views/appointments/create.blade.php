@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-6">
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight mb-4">Recherchez un praticien</h1>
        <p class="text-lg text-gray-500">Trouvez le bon spécialiste et réservez votre consultation en quelques clics.</p>
    </div>

    <!-- Plus tard, on mettra une vraie barre de recherche ici -->
    <!-- <div class="bg-white p-4 rounded-full shadow-lg ..."> -->

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @forelse($doctors as $doctor)
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 flex flex-col items-center text-center hover:shadow-lg transition-all hover:-translate-y-1">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-indigo-100 to-blue-200 flex items-center justify-center text-indigo-700 font-bold text-3xl border-4 border-white shadow-md mb-4 mt-2 shrink-0">
                    {{ substr($doctor->last_name, 0, 1) }}
                </div>
                
                <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-1">Dr. {{ $doctor->first_name }} {{ $doctor->last_name }}</h3>
                <p class="text-blue-600 font-bold text-sm mb-2">{{ $doctor->specialty ?? 'Médecin Généraliste' }}</p>
                <div class="text-gray-500 text-xs font-medium mb-6 flex items-center justify-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    {{ $doctor->city ?? 'Non renseignée' }}
                </div>

                <a href="{{ route('doctor.show', $doctor->id) }}" class="mt-auto w-full bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white font-bold py-2.5 rounded-xl transition-colors">
                    Prendre Rendez-vous
                </a>
            </div>
        @empty
            <div class="col-span-full bg-gray-50 text-center py-12 rounded-3xl border border-gray-200">
                <p class="text-gray-500 font-medium">Aucun praticien n'est enregistré pour le moment.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection