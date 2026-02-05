<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competence;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{
    public function index()
    {
        $competences = Competence::latest()->get();
        return view('admin.competences.index', compact('competences'));
    }

    public function create()
    {
        return view('admin.competences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:competences|max:50',
            'label' => 'required|string|max:255',
        ]);

        Competence::create($validated);

        return redirect()->route('admin.competences.index')
            ->with('success', 'Compétence créée avec succès.');
    }

    public function edit(Competence $competence)
    {
        return view('admin.competences.edit', compact('competence'));
    }

    public function update(Request $request, Competence $competence)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:competences,code,' . $competence->id,
            'label' => 'required|string|max:255',
        ]);

        $competence->update($validated);

        return redirect()->route('admin.competences.index')
            ->with('success', 'Compétence mise à jour avec succès.');
    }

    public function destroy(Competence $competence)
    {
        $competence->delete();

        return redirect()->route('admin.competences.index')
            ->with('success', 'Compétence supprimée avec succès.');
    }
}
