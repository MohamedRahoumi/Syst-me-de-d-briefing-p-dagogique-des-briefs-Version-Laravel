@extends('layouts.app')

@section('title', 'Modifier une Classe')

@section('content')
<div class="px-4 sm:px-0">
    <h3 class="text-2xl font-semibold leading-7 text-gray-900">Modifier une Classe</h3>
</div>

<div class="mt-6 bg-white shadow sm:rounded-lg">
    <form action="{{ route('admin.classes.update', $class) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        
        <div class="space-y-6">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nom de la classe</label>
                <input type="text" name="name" id="name" value="{{ old('name', $class->name) }}" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Utilisateurs</label>
                <div class="space-y-2 max-h-64 overflow-y-auto border rounded p-3">
                    @foreach($teachers as $teacher)
                    <div class="flex items-center">
                        <input type="checkbox" name="users[]" value="{{ $teacher->id }}" id="user_{{ $teacher->id }}"
                               {{ $class->users->contains($teacher->id) ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="user_{{ $teacher->id }}" class="ml-2 text-sm text-gray-700">
                            {{ $teacher->name }} (Enseignant)
                        </label>
                    </div>
                    @endforeach
                    @foreach($learners as $learner)
                    <div class="flex items-center">
                        <input type="checkbox" name="users[]" value="{{ $learner->id }}" id="user_{{ $learner->id }}"
                               {{ $class->users->contains($learner->id) ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="user_{{ $learner->id }}" class="ml-2 text-sm text-gray-700">
                            {{ $learner->name }} (Apprenant)
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="{{ route('admin.classes.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Annuler</a>
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection
