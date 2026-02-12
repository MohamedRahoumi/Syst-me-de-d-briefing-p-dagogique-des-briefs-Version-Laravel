@extends('layouts.app')

@section('title', 'Débriefing - ' . $learner->name)
@section('header', 'Débriefing')

@section('content')
<div class="mb-6">
    <a href="{{ route('teacher.briefs.show', $brief) }}" class="flex items-center text-sm text-slate-500 hover:text-indigo-600 transition-colors mb-4">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Retour au brief
    </a>

    <div class="flex items-center gap-4 mb-2">
        <div class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xl">
             {{ substr($learner->name, 0, 1) }}
        </div>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">{{ $learner->name }}</h2>
            <p class="text-slate-500">Débriefing pour le brief <strong>{{ $brief->title }}</strong></p>
        </div>
    </div>
</div>

<div class="glass-panel p-6 rounded-2xl max-w-4xl mx-auto">
    <form action="{{ route('teacher.briefs.store_evaluation', ['brief' => $brief, 'learner' => $learner]) }}" method="POST">
        @csrf
        
        <div class="space-y-8">
            @foreach($brief->competences as $competence)
            <div class="border-b border-slate-100 pb-6 last:border-0 last:pb-0">
                <div class="mb-4">
                    <input type="hidden" name="evaluations[{{ $loop->index }}][competence_id]" value="{{ $competence->id }}">
                    <div class="flex items-baseline justify-between mb-2">
                         <h3 class="text-lg font-bold text-slate-800">{{ $competence->code }}</h3>
                         <span class="text-sm text-slate-400">{{ $competence->label }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Validation</label>
                        <div class="flex items-center">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="evaluations[{{ $loop->index }}][is_validated]" value="1" class="sr-only peer"
                                    {{ old('evaluations.'.$loop->index.'.is_validated') ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                <span class="ml-3 text-sm font-medium text-gray-900 peer-checked:text-green-600 peer-checked:font-bold">Valider la compétence</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8 border-t border-slate-100 pt-6">
             <label class="block text-lg font-bold text-slate-800 mb-4">Commentaire global</label>
             <textarea name="teacher_comment" rows="4" class="w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm" placeholder="Feedback général sur le travail de l'apprenant..."></textarea>
        </div>

        <div class="mt-8 flex justify-end gap-4">
            <a href="{{ route('teacher.briefs.show', $brief) }}" class="px-6 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-medium hover:bg-slate-50 transition-colors">Annuler</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white font-medium hover:bg-indigo-700 shadow-lg hover:shadow-indigo-500/30 transition-all">
                Enregistrer le débrief
            </button>
        </div>
    </form>
</div>
@endsection
