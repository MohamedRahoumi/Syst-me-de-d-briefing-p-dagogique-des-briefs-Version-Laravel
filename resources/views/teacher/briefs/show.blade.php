@extends('layouts.app')

@section('title', $brief->title)
@section('header', 'Détails du Brief')

@section('content')
<div class="mb-6">
    <a href="{{ route('teacher.briefs.index') }}" class="flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Retour aux briefs
    </a>
    
    <div class="flex justify-between items-start">
        <div>
           <h2 class="text-3xl font-bold font-display text-slate-800">{{ $brief->title }}</h2> 
           <div class="flex items-center gap-3 mt-2">
               <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $brief->type === 'projet' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-pink-50 text-pink-700 border border-pink-200' }}">
                    {{ ucfirst($brief->type) }}
               </span>
               <span class="text-slate-500 text-sm">Sprint: {{ $brief->sprint->name }}</span>
               <span class="text-slate-500 text-sm">Classe: {{ $brief->sprint->class->name }}</span>
           </div>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('teacher.briefs.edit', $brief) }}" class="bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-4 py-2 rounded-xl text-sm font-medium transition-colors">Modifier</a>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Info -->
    <div class="lg:col-span-2 space-y-6">
        <div class="glass-panel p-6 rounded-2xl">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Description</h3>
            <div class="prose prose-slate max-w-none text-slate-600">
                {!! nl2br(e($brief->description)) !!}
            </div>
            
            <div class="mt-8">
                <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-3">Compétences visées</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($brief->competences as $competence)
                        <div class="bg-yellow-50 text-yellow-800 border border-yellow-200 px-3 py-1.5 rounded-lg text-sm">
                            <span class="font-bold">{{ $competence->code }}</span>: {{ $competence->label }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Student List / Evaluation Status -->
        <div class="glass-panel p-6 rounded-2xl">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Suivi des Apprenants</h3>
            <div class="overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200/50">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Apprenant</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Livrable</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Statut</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/50">
                        @foreach($brief->sprint->class->users()->where('role', 'learner')->get() as $learner)
                        @php
                            $delivery = $brief->deliveries()->where('user_id', $learner->id)->first();
                            $isEvaluated = $brief->evaluations()->where('learner_id', $learner->id)->count() > 0;
                        @endphp
                        <tr class="hover:bg-white/50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs mr-3">
                                        {{ substr($learner->name, 0, 1) }}
                                    </div>
                                    <span class="text-sm font-medium text-slate-900">{{ $learner->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @if($delivery)
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                ✓ Soumis
                                            </span>
                                        </div>
                                        <a href="{{ $delivery->content }}" target="_blank" class="text-xs text-indigo-600 hover:text-indigo-800 hover:underline block truncate max-w-xs" title="{{ $delivery->content }}">
                                            {{ Str::limit($delivery->content, 40) }}
                                        </a>
                                        <p class="text-xs text-slate-400">{{ $delivery->created_at->format('d/m/Y à H:i') }}</p>
                                        @if($delivery->teacher_comment)
                                            <p class="text-xs text-slate-600 italic mt-1">💬 {{ Str::limit($delivery->teacher_comment, 50) }}</p>
                                        @endif
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800">
                                        ⏳ Non soumis
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($isEvaluated)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Évalué</span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-slate-100 text-slate-800">Non évalué</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('teacher.briefs.evaluate', ['brief' => $brief, 'learner' => $learner]) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                    {{ $isEvaluated ? 'Modifier' : 'Évaluer' }}
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Sidebar Stats -->
    <div class="space-y-6">
        <div class="glass-panel p-6 rounded-2xl">
            <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-4">Informations</h3>
            <div class="space-y-4">
                <div>
                    <label class="text-xs text-slate-500">Durée estimée</label>
                    <p class="font-medium text-slate-800">{{ $brief->estimated_duration }} heures</p>
                </div>
                 <div>
                    <label class="text-xs text-slate-500">Date de création</label>
                    <p class="font-medium text-slate-800">{{ $brief->created_at->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
