<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Agenda Médical Premium') }}</title>
    <!-- On charge directement Inter depuis Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Utilisation du CDN TailwindCSS au lieu de Vite (car NPM n'est pas installé) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 flex flex-col min-h-screen selection:bg-blue-500 selection:text-white">

    <!-- Navbar: Glassmorphism Effect -->
    <nav class="sticky top-0 z-50 w-full backdrop-blur-md bg-white/70 border-b border-gray-200 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Brand -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold text-xl shadow-md shadow-blue-500/30">
                        AM
                    </div>
                    <a href="{{ route('appointments.index') }}" class="font-bold text-xl tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-indigo-800">
                        Agenda Médical
                    </a>
                </div>
                
                <!-- Links (Desktop) -->
                <div class="hidden md:flex space-x-8 items-center">
                    @auth
                        <a href="{{ route('appointments.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Tous les RDV</a>
                        @if(Auth::user()->role === 'patient')
                            <a href="{{ route('appointments.create') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Nouveau RDV</a>
                        @elseif(Auth::user()->role === 'doctor')
                            <a href="{{ route('availabilities.index') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Mes Disponibilités</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Connexion</a>
                        <a href="{{ route('register') }}" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">S'inscrire</a>
                    @endauth
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-4">
                    @auth
                        <div class="hidden md:flex items-center gap-2 mr-2">
                            <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-sm">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                        </div>
                        
                        @if(Auth::user()->role === 'patient')
                            <a href="{{ route('appointments.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-medium py-2 px-5 rounded-full shadow-lg shadow-blue-500/30 transform hover:-translate-y-0.5 transition-all duration-300">
                                + Prendre RDV
                            </a>
                        @elseif(Auth::user()->role === 'doctor')
                            <a href="{{ route('availabilities.index') }}" class="bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-medium py-2 px-5 rounded-full shadow-lg shadow-indigo-500/30 transform hover:-translate-y-0.5 transition-all duration-300">
                                Gérer mon planning
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-gray-50 border border-gray-200 text-sm font-bold text-gray-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-all" title="Déconnexion">
                                <span>Déconnexion</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 font-medium hover:text-blue-600 transition-colors">Connexion</a>
                        <a href="{{ route('register') }}" class="bg-gray-900 hover:bg-black text-white font-medium py-2 px-5 rounded-full shadow-md transition-all">S'inscrire</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Page Alert Messages (Toast style) -->
    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm animate-[slideIn_0.3s_ease-out]">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm animate-[slideIn_0.3s_ease-out]">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content Area -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-auto py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center z-[1]">
            <p class="text-gray-500 text-sm">© {{ date('Y') }} Agenda Médical Premium. Tous droits réservés.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="text-gray-400 hover:text-blue-500 transition-colors">Politique de confidentialité</a>
                <a href="#" class="text-gray-400 hover:text-blue-500 transition-colors">Contact</a>
            </div>
        </div>
    </footer>

    <style>
        @keyframes slideIn {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</body>
</html>
