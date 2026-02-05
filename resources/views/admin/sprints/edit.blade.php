@extends('layouts.app')

@section('title', 'Modifier un Sprint')

@section('content')
<div class="px-4 sm:px-0"><h3 class="text-2xl font-semibold leading-7 text-gray-900">Modifier un Sprint</h3></div>

<div class="mt-6 bg-white shadow sm:rounded-lg">
    <form action="{{ route('admin.sprints.update', $sprint) }}" method="POST" class="p-6">
        @csrf
        @method('PUT')
        <div class="space-y-6">
            <div>
                <label for="class_id" class="block text-sm font-medium text-gray-700">Classe</label>
                <select name="class_id" id="class_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $sprint->class_id == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
                <input type="text" name="name" id="name" value="{{ $sprint->name }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label for="duration" class="block text-sm font-medium text-gray-700">Durée (jours)</label>
                <input type="number" name="duration" id="duration" value="{{ $sprint->duration }}" required min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
            <div>
                <label for="order" class="block text-sm font-medium text-gray-700">Ordre</label>
                <input type="number" name="order" id="order" value="{{ $sprint->order }}" required min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
            </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-x-6">
            <a href="{{ route('admin.sprints.index') }}" class="text-sm font-semibold leading-6 text-gray-900">Annuler</a>
            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
