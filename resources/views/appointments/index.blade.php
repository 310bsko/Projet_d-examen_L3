@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4">
    <div>
        @if(Auth::user()->role === 'doctor')
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Mon Tableau de Bord</h1>
            <p class="text-gray-500 mt-2 font-medium">Bienvenue Dr. {{ Auth::user()->name }}, voici vos demandes de rendez-vous.</p>
        @else
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Mes Rendez-vous</h1>
            <p class="text-gray-500 mt-2 font-medium">Suivez l'état de vos demandes de consultation au cabinet.</p>
        @endif
    </div>
    
    <div class="flex gap-3">
        @if(Auth::user()->role === 'doctor')
            <a href="{{ route('availabilities.index') }}" class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-200 text-indigo-700 hover:bg-indigo-100 font-bold py-2.5 px-6 rounded-xl shadow-sm transition-all hover:shadow">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Gérer mes disponibilités
            </a>
        @elseif(Auth::user()->role === 'patient')
            <a href="{{ route('appointments.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white hover:from-blue-700 hover:to-indigo-700 font-bold py-2.5 px-6 rounded-xl shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-0.5">
                + Nouveau RDV
            </a>
        @endif
    </div>
</div>

@if($appointments->isEmpty())
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 text-center mt-6">
        <div class="w-24 h-24 mx-auto bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mb-6 shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">
            @if(Auth::user()->role === 'doctor')
                Votre planning est vide
            @else
                L'agenda est vide
            @endif
        </h3>
        <p class="text-gray-500 mb-8 max-w-sm mx-auto">
            @if(Auth::user()->role === 'doctor')
                Aucun patient ne vous a demandé de rendez-vous pour le moment.
            @elseif(Auth::user()->role === 'patient')
                Commencez par planifier une nouvelle consultation.
            @endif
        </p>
        @if(Auth::user()->role === 'patient')
            <a href="{{ route('appointments.create') }}" class="inline-flex items-center gap-2 font-bold text-white bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-full shadow-lg shadow-blue-500/30 transition-all hover:-translate-y-0.5">
                Prendre le premier rendez-vous
            </a>
        @endif
    </div>
@else
    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/80 text-gray-500 text-xs uppercase tracking-widest font-bold border-b border-gray-100">
                        <th class="px-6 py-5">Praticien</th>
                        <th class="px-6 py-5">Patient</th>
                        <th class="px-6 py-5">Information du Créneau</th>
                        <th class="px-6 py-5">Statut</th>
                        <th class="px-6 py-5 text-right w-32">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @foreach($appointments as $appointment)
                        <tr class="hover:bg-blue-50/40 transition-colors group">
                            <!-- Medecin -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-50 to-blue-100 flex items-center justify-center text-indigo-700 font-bold border border-indigo-200/50 shadow-sm shrink-0">
                                        {{ substr($appointment->doctor->last_name ?? 'X', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900 text-base">Dr. {{ $appointment->doctor->last_name ?? 'Inconnu' }}</p>
                                        <p class="text-xs text-indigo-600 font-medium">{{ $appointment->doctor->specialty ?? 'Généraliste' }}</p>
                                    </div>
                                </div>
                            </td>
                            <!-- Patient -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gray-100 border-2 border-white shadow-sm flex items-center justify-center text-gray-600 font-bold text-xs shrink-0">
                                        {{ substr($appointment->patient->first_name ?? 'X', 0, 1) }}
                                    </div>
                                    <p class="font-semibold text-gray-700">{{ $appointment->patient->first_name ?? '' }} {{ $appointment->patient->last_name ?? 'Inconnu' }}</p>
                                </div>
                            </td>
                            <!-- Date & Time -->
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($appointment->start_at)->translatedFormat('d M Y') }}</span>
                                    <span class="text-gray-500 font-medium mt-0.5 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ \Carbon\Carbon::parse($appointment->start_at)->format('H:i') }} &rarr; {{ \Carbon\Carbon::parse($appointment->end_at)->format('H:i') }}
                                    </span>
                                </div>
                            </td>
                            <!-- Status -->
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold border
                                    @if($appointment->status == 'confirmé') bg-green-50 text-green-700 border-green-200
                                    @elseif($appointment->status == 'refusé') bg-red-50 text-red-700 border-red-200
                                    @else bg-amber-50 text-amber-700 border-amber-200
                                    @endif">
                                    <span class="w-2 h-2 rounded-full 
                                        @if($appointment->status == 'confirmé') bg-green-500
                                        @elseif($appointment->status == 'refusé') bg-red-500
                                        @else bg-amber-500 animate-pulse
                                        @endif"></span>
                                    {{ ucfirst($appointment->status ?? 'Planifié') }}
                                </span>
                            </td>
                            <!-- Action -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if(Auth::user()->role === 'doctor' && $appointment->status === 'en attente')
                                        <form action="{{ route('appointments.accept', $appointment->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="p-2 text-green-600 bg-green-50 hover:bg-green-600 hover:text-white rounded-lg transition-colors border border-green-200 hover:border-transparent" title="Accepter">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            </button>
                                        </form>
                                        <form action="{{ route('appointments.reject', $appointment->id) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-600 hover:text-white rounded-lg transition-colors border border-red-200 hover:border-transparent" title="Refuser">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    @if(Auth::user()->role === 'doctor')
                                        <a href="{{ route('appointments.agenda', ['doctor_id' => $appointment->doctor_id, 'date' => \Carbon\Carbon::parse($appointment->start_at)->format('Y-m-d')]) }}" 
                                           class="inline-flex items-center justify-center rounded-xl bg-gray-50 text-gray-600 hover:text-white hover:bg-blue-600 p-2.5 transition-all shadow-sm border border-gray-200 hover:border-blue-600 group-hover:scale-110" title="Voir le planning de ce jour">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </a>
                                    @else
                                        <a href="{{ route('doctor.show', $appointment->doctor_id) }}" 
                                           class="inline-flex items-center justify-center rounded-xl bg-gray-50 text-gray-600 hover:text-white hover:bg-blue-600 p-2.5 transition-all shadow-sm border border-gray-200 hover:border-blue-600 group-hover:scale-110" title="Voir le profil du praticien">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
