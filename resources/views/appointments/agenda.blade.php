@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('appointments.index') }}" class="text-sm font-medium text-gray-500 hover:text-blue-600 flex items-center gap-1 transition-colors w-fit p-2 -ml-2 rounded-lg hover:bg-blue-50">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Retour à l'accueil
    </a>
</div>

<div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8 mt-2">
    <div class="flex items-center gap-4">
        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white flex items-center justify-center text-2xl font-bold shadow-lg shadow-indigo-500/30">
            {{ substr($doctor->last_name, 0, 1) }}
        </div>
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Agenda Dr. {{ $doctor->last_name }}</h1>
            <p class="text-indigo-600 font-medium">{{ $doctor->specialty ?? 'Médecine Générale' }}</p>
        </div>
    </div>

    <!-- Navigation Date -->
    <form action="{{ route('appointments.agenda', $doctor->id) }}" method="GET" class="flex items-center gap-2 bg-white p-2 rounded-2xl border border-gray-200 shadow-sm focus-within:ring-2 focus-within:ring-indigo-100 transition-all">
        <label class="text-sm font-semibold text-gray-500 uppercase tracking-widest pl-3 pr-1">Date</label>
        <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" 
               class="border-none bg-gray-50 hover:bg-gray-100 rounded-xl py-2 px-3 focus:ring-0 font-medium text-gray-700 cursor-pointer transition-colors">
    </form>
</div>

<div class="bg-white rounded-3xl shadow-xl shadow-gray-200/50 border border-gray-100 p-8">
    <h2 class="text-xl font-bold border-b border-gray-100 pb-4 mb-8 text-gray-800 flex items-center gap-3">
        <div class="p-2 bg-indigo-50 rounded-lg text-indigo-500">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        </div>
        Planning du {{ \Carbon\Carbon::parse($date)->translatedFormat('l d F Y') }}
    </h2>

    @if($appointments->isEmpty())
        <div class="text-center py-16">
            <div class="w-24 h-24 mx-auto bg-green-50 rounded-full flex items-center justify-center mb-6 shadow-inner">
                <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.514M11 4v.01M12 9v.01"/></svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Journée libre !</h3>
            <p class="text-gray-500 text-lg">Aucun rendez-vous n'est planifié pour ce jour.</p>
        </div>
    @else
        <!-- Timeline CSS Layout -->
        <div class="relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-indigo-100 before:via-gray-200 before:to-transparent pb-4">
            @foreach($appointments as $appointment)
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group mb-8 last:mb-0">
                    <!-- Marker -->
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-gradient-to-br from-indigo-500 to-purple-500 text-white shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-md z-10 transition-transform duration-300 group-hover:scale-110">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    
                    <!-- Card -->
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-3rem)] bg-white border border-gray-100 group-hover:border-indigo-200 p-6 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-50">
                            <span class="font-extrabold text-indigo-600 text-xl tracking-tight bg-indigo-50 px-3 py-1 rounded-lg">
                                {{ \Carbon\Carbon::parse($appointment->start_at)->format('H:i') }} - {{ \Carbon\Carbon::parse($appointment->end_at)->format('H:i') }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                {{ $appointment->status == 'confirmé' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ ucfirst($appointment->status ?? 'Planifié') }}
                            </span>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 font-bold border border-white shadow-sm shrink-0 text-lg">
                                {{ substr($appointment->patient->first_name ?? 'X', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 font-medium mb-0.5">Patient</p>
                                <p class="font-bold text-gray-900 text-lg">{{ $appointment->patient->first_name ?? '' }} {{ $appointment->patient->last_name ?? 'Inconnu' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
