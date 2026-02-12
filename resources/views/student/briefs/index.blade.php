@extends('layouts.app')

@section('title', 'Mes Briefs')
@section('header', 'Mes Briefs')

@section('content')
<div class="glass-panel p-6 rounded-2xl">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-slate-500 border-b border-slate-200">
                    <th class="px-4 py-3 font-semibold">Titre</th>
                    <th class="px-4 py-3 font-semibold">Sprint</th>
                    <th class="px-4 py-3 font-semibold">Durée</th>
                    <th class="px-4 py-3 font-semibold">État</th>
                    <th class="px-4 py-3 font-semibold text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($briefs as $brief)
                    <tr class="hover:bg-indigo-50/30 transition-colors">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $brief->title }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $brief->sprint->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $brief->estimated_duration }}h</td>
                        <td class="px-4 py-3">
                            @php
                                $delivery = $brief->deliveries->first();
                            @endphp
                            @if($delivery)
                                <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Soumis</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold text-amber-700 bg-amber-100 rounded-full">À faire</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('student.briefs.show', $brief) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">Voir &rarr;</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                            Aucun brief assigné pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
