@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Administrateur')

@section('content')
<div class="mb-8 p-6 glass-panel rounded-2xl">
    <h2 class="text-xl font-bold text-slate-800 mb-2">Bienvenue, {{ auth()->user()->name }} 👋</h2>
    <p class="text-slate-500">Vue d'ensemble de votre système de débriefing.</p>
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
    <!-- Users Card -->
    <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <span class="text-6xl text-indigo-600">👥</span>
        </div>
        <div class="relative z-10">
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Utilisateurs</p>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $stats['users'] }}</p>
            <div class="mt-4 flex items-center text-xs font-medium text-emerald-600">
               <span class="bg-emerald-100 px-2 py-1 rounded-full">Actifs</span>
            </div>
        </div>
    </div>
    
    <!-- Teachers Card -->
     <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <span class="text-6xl text-blue-600">👨‍🏫</span>
        </div>
        <div class="relative z-10">
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Enseignants</p>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $stats['teachers'] }}</p>
        </div>
    </div>

    <!-- Learners Card -->
    <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
             <span class="text-6xl text-purple-600">🎓</span>
        </div>
        <div class="relative z-10">
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Apprenants</p>
            <p class="text-3xl font-bold text-slate-800 mt-2">{{ $stats['learners'] }}</p>
        </div>
    </div>

    <!-- Classes Card -->
     <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
            <span class="text-6xl text-orange-600">🏫</span>
        </div>
        <div class="relative z-10">
             <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Classes</p>
             <p class="text-3xl font-bold text-slate-800 mt-2">{{ $stats['classes'] }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
    <!-- Sprints -->
     <div class="glass-panel p-6 rounded-2xl border-l-4 border-indigo-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                 <p class="text-sm font-medium text-slate-500">Sprints actifs</p>
                 <p class="text-2xl font-bold text-indigo-600 mt-1">{{ $stats['sprints'] }}</p>
            </div>
            <div class="p-3 bg-indigo-50 rounded-xl text-indigo-600 text-xl">🏃</div>
        </div>
    </div>

    <!-- Briefs -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-pink-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                 <p class="text-sm font-medium text-slate-500">Briefs disponibles</p>
                 <p class="text-2xl font-bold text-pink-600 mt-1">{{ $stats['briefs'] }}</p>
            </div>
            <div class="p-3 bg-pink-50 rounded-xl text-pink-600 text-xl">📋</div>
        </div>
    </div>

    <!-- Competences -->
    <div class="glass-panel p-6 rounded-2xl border-l-4 border-yellow-500 hover:shadow-lg transition-shadow">
        <div class="flex items-center justify-between">
             <div>
                 <p class="text-sm font-medium text-slate-500">Compétences</p>
                 <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $stats['competences'] }}</p>
            </div>
             <div class="p-3 bg-yellow-50 rounded-xl text-yellow-600 text-xl">⭐</div>
        </div>
    </div>
</div>
@endsection
