<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sprint;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class SprintController extends Controller
{
    public function index()
    {
        $sprints = Sprint::with('class')->latest()->get();
        return view('admin.sprints.index', compact('sprints'));
    }

    public function create()
    {
        $classes = ClassModel::all();
        return view('admin.sprints.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'order' => 'required|integer|min:0',
        ]);

        Sprint::create($validated);

        return redirect()->route('admin.sprints.index')
            ->with('success', 'Sprint créé avec succès.');
    }

    public function edit(Sprint $sprint)
    {
        $classes = ClassModel::all();
        return view('admin.sprints.edit', compact('sprint', 'classes'));
    }

    public function update(Request $request, Sprint $sprint)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'order' => 'required|integer|min:0',
        ]);

        $sprint->update($validated);

        return redirect()->route('admin.sprints.index')
            ->with('success', 'Sprint mis à jour avec succès.');
    }

    public function destroy(Sprint $sprint)
    {
        $sprint->delete();

        return redirect()->route('admin.sprints.index')
            ->with('success', 'Sprint supprimé avec succès.');
    }
}
