@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center -mt-10">
    <div class="w-full max-w-md">
        <!-- Brand/Logo Area -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-extrabold font-display bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-violet-600 tracking-tight mb-2">
                Sim-L
            </h1>
            <p class="text-slate-500 text-sm font-medium">Système de Débriefing Pédagogique</p>
        </div>

        <!-- Glass Card -->
        <div class="glass-panel text-left p-8 rounded-2xl shadow-xl relative overflow-hidden backdrop-blur-2xl">
            <!-- Decorative gradient blur -->
            <div class="absolute -top-10 -left-10 w-32 h-32 bg-indigo-500/20 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-purple-500/20 rounded-full blur-3xl"></div>

            <form class="space-y-6 relative z-10" action="{{ route('login') }}" method="POST">
                @csrf
                
                <h2 class="text-2xl font-bold text-slate-800 text-center mb-6 font-display">Bon, on s'y met ? 👋</h2>

                <div class="space-y-5">
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">Adresse Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </span>
                            <input id="email" name="email" type="email" required 
                                   class="block w-full pl-10 pr-4 py-3 bg-white/50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm font-medium" 
                                   placeholder="votre@email.com" value="{{ old('email') }}">
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label for="password" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider">Mot de passe</label>
                            
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <input id="password" name="password" type="password" required 
                                   class="block w-full pl-10 pr-4 py-3 bg-white/50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all shadow-sm font-medium" 
                                   placeholder="••••••••">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" 
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded transition duration-200">
                        <label for="remember" class="ml-2 block text-sm text-slate-600 font-medium">
                            Se souvenir de moi
                        </label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">
                            Oublié ?
                        </a>
                    @endif
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="group relative w-full flex justify-center py-3.5 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transform transition-all duration-200 hover:scale-[1.02] hover:shadow-lg shadow-md hover:shadow-indigo-500/30">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-indigo-300 group-hover:text-indigo-200 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14" />
                            </svg>
                        </span>
                        Se connecter
                    </button>
                </div>
            </form>
        </div>
        
        <p class="mt-8 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Sim-L. Tous droits réservés.
        </p>
    </div>
</div>

<style>
    /* Override padding for login page specifically if needed */
    main { padding: 0 !important; }
    /* Hide sidebar and header elements for login page automatically via template logic or CSS override */
    aside, header { display: none !important; }
    /* Fix alignment since we removed the sidebar space */
    .flex-1 { margin-left: 0 !important; }
</style>
@endsection
