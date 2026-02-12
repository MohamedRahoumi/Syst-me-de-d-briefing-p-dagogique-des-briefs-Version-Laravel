@extends('layouts.app')

@section('title', 'Modifier le Brief')
@section('header', 'Modifier le Brief')

@section('content')
<div class="glass-panel p-8 rounded-2xl max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-800">Modifier le Brief</h2>
        <p class="text-slate-500 text-sm">Mettre à jour les informations du brief.</p>
    </div>

    <form action="{{ route('teacher.briefs.update', $brief) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="sprint_id" class="block text-sm font-medium text-slate-700 mb-1">Sprint</label>
                <select name="sprint_id" id="sprint_id" required class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    @foreach($sprints as $sprint)
                    <option value="{{ $sprint->id }}" {{ $brief->sprint_id == $sprint->id ? 'selected' : '' }}>{{ $sprint->name }} ({{ $sprint->class->name }})</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label for="type" class="block text-sm font-medium text-slate-700 mb-1">Type</label>
                <select name="type" id="type" required class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
                    <option value="individual" {{ $brief->type == 'individual' ? 'selected' : '' }}>Individuel</option>
                    <option value="collective" {{ $brief->type == 'collective' ? 'selected' : '' }}>Collectif</option>
                </select>
            </div>
        </div>

        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Titre du Brief</label>
            <input type="text" name="title" id="title" value="{{ $brief->title }}" required class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" id="description" rows="4" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">{{ $brief->description }}</textarea>
        </div>

        <div>
            <label for="estimated_duration" class="block text-sm font-medium text-slate-700 mb-1">Durée estimée (heures)</label>
            <input type="number" name="estimated_duration" id="estimated_duration" value="{{ $brief->estimated_duration }}" required min="1" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Compétences Ciblées</label>
            <div class="bg-white/50 border border-slate-200 rounded-xl p-4 max-h-60 overflow-y-auto space-y-2">
                @foreach($competences as $competence)
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                         <input type="checkbox" name="competences[]" value="{{ $competence->id }}" id="comp_{{ $competence->id }}" 
                            {{ $brief->competences->contains($competence->id) ? 'checked' : '' }}
                            class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="comp_{{ $competence->id }}" class="font-medium text-slate-700">{{ $competence->code }}</label>
                        <p class="text-slate-500 text-xs">{{ $competence->label }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-200">
            <a href="{{ route('teacher.briefs.index') }}" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-800 transition-colors">Annuler</a>
            <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-all shadow-md hover:shadow-lg">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection
