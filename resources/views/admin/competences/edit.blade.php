@extends('layouts.app')

@section('title', 'Modifier une Compétence')

@section('content')
<div class="px-4 sm:px-0"><h3 class="text-2xl font-semibold leading-7 text-gray-900">Modifier une Compétence</h3></div>

<div class="mt-6 bg-white shadow sm:rounded-lg">
    <form action="{{ route('admin.competences.update', $competence) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="code" class="block text-sm font-medium text-gray-700">Code</label>
                <input type="text" name="code" id="code" value="{{ $competence->code }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label for="label" class="block text-sm font-medium text-gray-700">Libellé</label>
                <input type="text" name="label" id="label" value="{{ $competence->label }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="{{ route('admin.competences.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Annuler</a>
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
