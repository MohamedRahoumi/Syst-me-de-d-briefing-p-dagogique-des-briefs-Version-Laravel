@extends('layouts.app')

@section('title', 'Modifier un Brief')

@section('content')
<div class="px-4 sm:px-0"><h3 class="text-2xl font-semibold leading-7 text-gray-900">Modifier un Brief</h3></div>

<div class="mt-6 bg-white shadow sm:rounded-lg">
    <form action="{{ route('admin.briefs.update', $brief) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="sprint_id" class="block text-sm font-medium text-gray-700">Sprint</label>
                <select name="sprint_id" id="sprint_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    @foreach($sprints as $sprint)
                    <option value="{{ $sprint->id }}" {{ $brief->sprint_id == $sprint->id ? 'selected' : '' }}>{{ $sprint->name }} ({{ $sprint->class->name }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Titre</label>
                <input type="text" name="title" id="title" value="{{ $brief->title }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ $brief->description }}</textarea>
            </div>
            <div>
                <label for="estimated_duration" class="block text-sm font-medium text-gray-700">Durée estimée (heures)</label>
                <input type="number" name="estimated_duration" id="estimated_duration" value="{{ $brief->estimated_duration }}" required min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                <select name="type" id="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    <option value="individual" {{ $brief->type == 'individual' ? 'selected' : '' }}>Individuel</option>
                    <option value="collective" {{ $brief->type == 'collective' ? 'selected' : '' }}>Collectif</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Compétences</label>
                <div class="space-y-2 max-h-64 overflow-y-auto border rounded p-3">
                    @foreach($competences as $competence)
                    <div class="flex items-center">
                        <input type="checkbox" name="competences[]" value="{{ $competence->id }}" id="comp_{{ $competence->id }}" 
                               {{ $brief->competences->contains($competence->id) ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="comp_{{ $competence->id }}" class="ml-2 text-sm text-gray-700">{{ $competence->code }} - {{ $competence->label }}</label>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="{{ route('admin.briefs.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Annuler</a>
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
