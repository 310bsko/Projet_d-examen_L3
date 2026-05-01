@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mt-4">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-1">Gérer mes disponibilités</h1>
            <p class="text-gray-500">Configurez vos jours et heures d'ouverture pour la prise de RDV.</p>
        </div>
        <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-gray-500 hover:text-blue-600 flex items-center gap-1 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Retour
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Formulaires d'ajout -->
        <div class="md:col-span-1 space-y-8">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 sticky top-24">
                <h3 class="font-bold text-lg text-gray-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Nouvelle plage (Semaine)
                </h3>
                
                <form action="{{ route('availabilities.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Jour de la semaine</label>
                        <select name="day_of_week" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-2 focus:ring-2 focus:ring-indigo-500">
                            <option value="1">Lundi</option>
                            <option value="2">Mardi</option>
                            <option value="3">Mercredi</option>
                            <option value="4">Jeudi</option>
                            <option value="5">Vendredi</option>
                            <option value="6">Samedi</option>
                            <option value="0">Dimanche</option>
                        </select>
                     </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Heure de début</label>
                        <input type="time" name="start_time" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-2 focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Heure de fin</label>
                        <input type="time" name="end_time" required class="w-full rounded-xl border-gray-200 bg-gray-50 py-2 focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-xl shadow-md transition-all">
                        Ajouter
                    </button>
                </form>
            </div>

            <!-- Formulaire Blocage de Date (Congé) -->
            <div class="bg-red-50 rounded-2xl shadow-md border border-red-100 p-6">
                <h3 class="font-bold text-lg text-red-900 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Bloquer une date (Congé)
                </h3>
                <form action="{{ route('absences.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-red-800 mb-1">Date d'absence</label>
                        <input type="date" name="date" required class="w-full rounded-xl border-red-200 bg-white py-2 focus:ring-2 focus:ring-red-500 text-red-900">
                    </div>
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 rounded-xl shadow-md transition-all">
                        Bloquer cette date
                    </button>
                </form>
            </div>
        </div>

        <!-- Listes -->
        <div class="md:col-span-2 space-y-8">
            
            <!-- Liste des disponibilités existantes -->
            <div>
                <h2 class="text-xl font-bold text-gray-900 mb-4">Plages horaires standards</h2>
                <div class="space-y-4">
                    @php
                        $days = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
                    @endphp

                    @forelse($availabilities as $avail)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center justify-between hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-lg">
                                    {{ substr($days[$avail->day_of_week], 0, 3) }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $days[$avail->day_of_week] }}</p>
                                    <p class="text-sm text-gray-500 font-medium tracking-wide">
                                        {{ \Carbon\Carbon::parse($avail->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($avail->end_time)->format('H:i') }}
                                    </p>
                                </div>
                            </div>
                            <form action="{{ route('availabilities.destroy', $avail->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Supprimer cette plage">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="bg-blue-50 border border-blue-100 rounded-xl p-8 text-center">
                            <div class="w-16 h-16 bg-blue-100 text-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-blue-900 mb-2">Aucune disponibilité renseignée</h3>
                            <p class="text-blue-700">Vous n'avez pas encore défini vos horaires réguliers.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Liste des Absences -->
            <div>
                <h2 class="text-xl font-bold text-red-900 mb-4">Dates bloquées (Congés)</h2>
                <div class="space-y-4">
                    @forelse($absences as $absence)
                        <div class="bg-white rounded-xl shadow-sm border border-red-100 p-4 flex items-center justify-between hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center font-bold">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($absence->date)->translatedFormat('l d F Y') }}</p>
                                    <span class="inline-block mt-1 px-2 py-0.5 bg-red-100 text-red-800 text-xs font-bold rounded-md">Absent</span>
                                </div>
                            </div>
                            <form action="{{ route('absences.destroy', $absence->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-colors font-bold text-sm flex items-center gap-1">
                                    Réactiver
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 text-center text-gray-500 text-sm font-medium">
                            Aucun jour de congé n'est enregistré.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
