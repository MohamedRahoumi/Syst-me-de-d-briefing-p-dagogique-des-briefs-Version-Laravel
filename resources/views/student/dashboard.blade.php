@extends('layouts.app')

@section('title', 'Espace Apprenant')
@section('header', 'Tableau de bord')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Welcome Card -->
    <div class="glass-panel p-6 rounded-2xl col-span-full">
        <h2 class="text-2xl font-bold text-slate-800 mb-2">Bienvenue, {{ Auth::user()->name }} !</h2>
        <p class="text-slate-600">Retrouvez ici vos briefs et l'état de vos livrables.</p>
    </div>

    <!-- Briefs Stats -->
    <div class="glass-panel p-6 rounded-2xl hover:scale-[1.02] transition-transform duration-300">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-slate-700">Briefs en cours</h3>
            <span class="text-2xl">📋</span>
        </div>
        <div class="text-3xl font-bold text-indigo-600">
            {{-- Placeholder for count, can be passed from controller --}}
            -
        </div>
        <a href="{{ route('student.briefs.index') }}" class="mt-4 inline-block text-sm text-indigo-600 hover:text-indigo-800 font-medium">Voir tous les briefs &rarr;</a>
    </div>
</div>
@endsection
