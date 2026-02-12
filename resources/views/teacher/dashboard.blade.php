@extends('layouts.app')

@section('title', 'Teacher Dashboard')
@section('header', 'Espace Formateur')

@section('content')
<div class="mb-8 p-6 glass-panel rounded-2xl">
    <h2 class="text-xl font-bold text-slate-800 mb-2">Bonjour, {{ auth()->user()->name }} 👨‍🏫</h2>
    <p class="text-slate-500">Gérez vos briefs et suivez la progression de vos apprenants.</p>
</div>

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 mb-8">
    <a href="{{ route('teacher.briefs.create') }}" class="glass-panel p-6 rounded-2xl hover:bg-white/50 transition-all group border-l-4 border-indigo-500">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-slate-800">Assigner un Brief</h3>
            <span class="text-3xl group-hover:scale-110 transition-transform">📝</span>
        </div>
        <p class="text-sm text-slate-500">Créer un nouveau brief pour vos classes pour le sprint actuel.</p>
    </a>

     <div class="glass-panel p-6 rounded-2xl border-l-4 border-purple-500">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-slate-800">Sprints Actifs</h3>
             <span class="text-3xl">🏃</span>
        </div>
         <p class="text-3xl font-bold text-purple-600">{{ $activeSprints->count() }}</p>
         <p class="text-sm text-slate-500 mt-1">Sprints en cours</p>
    </div>
</div>

<div class="glass-panel rounded-2xl overflow-hidden shadow-lg">
    <div class="p-6 border-b border-slate-200/50 flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-800">Briefs Récents</h3>
        <a href="{{ route('teacher.briefs.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">Voir tout</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200/50">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Titre</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Sprint</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/50 bg-white/30">
                @forelse($briefs as $brief)
                <tr class="hover:bg-white/50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-900">{{ $brief->title }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $brief->sprint->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $brief->created_at->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('teacher.briefs.show', $brief) }}" class="text-indigo-600 hover:text-indigo-900">Voir / Évaluer</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-500">Aucun brief récent.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
