@extends('layouts.app')

@section('title', $brief->title)
@section('header', 'Détails du Brief')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Brief Details -->
    <div class="lg:col-span-2 space-y-6">
        <div class="glass-panel p-6 rounded-2xl">
            <h2 class="text-2xl font-bold text-slate-800 mb-4">{{ $brief->title }}</h2>
            <div class="prose prose-indigo text-slate-600 max-w-none">
                <p>{{ $brief->description }}</p>
            </div>
            
            <div class="mt-6 flex flex-wrap gap-4">
                <div class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium">
                    Sprint: {{ $brief->sprint->name ?? 'N/A' }}
                </div>
                <div class="px-3 py-1 bg-purple-50 text-purple-700 rounded-lg text-sm font-medium">
                    Durée: {{ $brief->estimated_duration }}h
                </div>
            </div>
        </div>

        <div class="glass-panel p-6 rounded-2xl">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Compétences visées</h3>
            <ul class="space-y-2">
                @forelse($brief->competences as $competence)
                    <li class="flex items-center text-slate-700">
                        <span class="mr-2 text-indigo-500">•</span>
                        {{ $competence->name }}
                    </li>
                @empty
                    <li class="text-slate-500 italic">Aucune compétence liée.</li>
                @endforelse
            </ul>
        </div>

        <!-- Evaluation Section -->
        @if($evaluations && $evaluations->count() > 0)
        <div class="glass-panel p-6 rounded-2xl border-2 border-green-200">
            <div class="flex items-center mb-4">
                <span class="text-2xl mr-3">✅</span>
                <h3 class="text-lg font-bold text-slate-800">Évaluation</h3>
            </div>
            
            @php
                $delivery = $brief->deliveries()->where('user_id', Auth::id())->first();
            @endphp

            @if($delivery && $delivery->teacher_comment)
            <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 mb-4">
                <h4 class="font-semibold text-indigo-900 mb-2 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                    Commentaire du professeur
                </h4>
                <p class="text-slate-700">{{ $delivery->teacher_comment }}</p>
            </div>
            @endif

            <div class="space-y-3">
                <h4 class="font-semibold text-slate-700 mb-3">Compétences évaluées :</h4>
                @foreach($evaluations as $evaluation)
                <div class="flex items-center justify-between p-3 rounded-lg {{ $evaluation->mastery_level === 'Validé' ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200' }}">
                    <div class="flex items-center flex-1">
                        <span class="text-xl mr-3">
                            {{ $evaluation->mastery_level === 'Validé' ? '✓' : '✗' }}
                        </span>
                        <div>
                            <span class="font-semibold {{ $evaluation->mastery_level === 'Validé' ? 'text-green-900' : 'text-red-900' }}">
                                {{ $evaluation->competence->code }}
                            </span>
                            <span class="text-slate-600"> - {{ $evaluation->competence->label }}</span>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-lg text-sm font-medium {{ $evaluation->mastery_level === 'Validé' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $evaluation->mastery_level }}
                    </span>
                </div>
                @endforeach
            </div>

            <div class="mt-4 pt-4 border-t border-slate-200">
                <p class="text-xs text-slate-500">
                    Évalué le {{ $evaluations->first()->created_at->format('d/m/Y à H:i') }}
                    par {{ $evaluations->first()->evaluator->name ?? 'Enseignant' }}
                </p>
            </div>
        </div>
        @else
        <div class="glass-panel p-6 rounded-2xl border-2 border-amber-200">
            <div class="flex items-center mb-2">
                <span class="text-2xl mr-3">⏳</span>
                <h3 class="text-lg font-bold text-slate-800">Évaluation en attente</h3>
            </div>
            <p class="text-slate-600">Votre travail n'a pas encore été évalué par l'enseignant.</p>
        </div>
        @endif
    </div>

    <!-- Submission Sidebar -->
    <div class="lg:col-span-1">
        <div class="glass-panel p-6 rounded-2xl sticky top-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Livrable</h3>
            
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($delivery)
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
                    <div class="flex items-center mb-2">
                        <span class="text-green-600 text-xl mr-2">✅</span>
                        <span class="font-bold text-green-800">Livrable soumis</span>
                    </div>
                    <p class="text-sm text-slate-600 mb-2">Lien envoyé :</p>
                    <a href="{{ $delivery->content }}" target="_blank" class="text-indigo-600 hover:underline break-all block p-2 bg-white rounded border border-green-100 text-sm">
                        {{ $delivery->content }}
                    </a>
                    <p class="text-xs text-slate-400 mt-2 text-right">
                        Soumis le {{ $delivery->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>
                
                <h4 class="font-medium text-slate-700 mb-2">Mettre à jour le lien</h4>
            @else
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-4">
                    <div class="flex items-center">
                        <span class="text-amber-600 text-xl mr-2">⏳</span>
                        <span class="font-bold text-amber-800">En attente de soumission</span>
                    </div>
                </div>
            @endif

            <form action="{{ route('student.briefs.submit', $brief) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="content" class="block text-sm font-medium text-slate-700 mb-1">Lien du repository / Livrable</label>
                    <input type="url" name="content" id="content" required placeholder="https://github.com/..." class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm"
                        value="{{ $delivery ? $delivery->content : old('content') }}">
                </div>
                
                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                    {{ $delivery ? 'Mettre à jour' : 'Envoyer le livrable' }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
