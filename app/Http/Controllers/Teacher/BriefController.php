<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\Sprint;
use App\Models\Competence;
use Illuminate\Http\Request;

class BriefController extends Controller
{
    public function index()
    {
        // Teacher sees all briefs or only those for their classes? 
        // For now, let's show all latest like Admin, can refine later.
        $briefs = Brief::with(['sprint.class', 'competences'])->latest()->get();
        return view('teacher.briefs.index', compact('briefs'));
    }

    public function create()
    {
        $sprints = Sprint::with('class')->get();
        $competences = Competence::all();
        return view('teacher.briefs.create', compact('sprints', 'competences'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sprint_id' => 'required|exists:sprints,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'estimated_duration' => 'required|integer|min:1',
            'type' => 'required|in:individual,collective',
            'competences' => 'required|array|min:1',
            'competences.*' => 'exists:competences,id',
        ]);

        $brief = Brief::create([
            'sprint_id' => $validated['sprint_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'estimated_duration' => $validated['estimated_duration'],
            'type' => $validated['type'],
        ]);

        $brief->competences()->attach($validated['competences']);

        return redirect()->route('teacher.briefs.index')
            ->with('success', 'Brief créé avec succès.');
    }

    public function show(Brief $brief)
    {
        $brief->load(['sprint.class.users', 'competences']); // Load students for evaluation
        return view('teacher.briefs.show', compact('brief'));
    }

    public function edit(Brief $brief)
    {
        $sprints = Sprint::with('class')->get();
        $competences = Competence::all();
        return view('teacher.briefs.edit', compact('brief', 'sprints', 'competences'));
    }

    public function update(Request $request, Brief $brief)
    {
         $validated = $request->validate([
            'sprint_id' => 'required|exists:sprints,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'estimated_duration' => 'required|integer|min:1',
            'type' => 'required|in:individual,collective',
            'competences' => 'required|array|min:1',
            'competences.*' => 'exists:competences,id',
        ]);

        $brief->update([
            'sprint_id' => $validated['sprint_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'estimated_duration' => $validated['estimated_duration'],
            'type' => $validated['type'],
        ]);

        $brief->competences()->sync($validated['competences']);

        return redirect()->route('teacher.briefs.index')
            ->with('success', 'Brief mis à jour avec succès.');
    }

    public function destroy(Brief $brief)
    {
        $brief->delete();
        return redirect()->route('teacher.briefs.index')
            ->with('success', 'Brief supprimé avec succès.');
    }
}
