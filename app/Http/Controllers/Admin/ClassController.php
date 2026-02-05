<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::withCount(['users', 'sprints'])->latest()->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $teachers = User::where('role', 'teacher')->get();
        $learners = User::where('role', 'learner')->get();
        return view('admin.classes.create', compact('teachers', 'learners'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'users' => 'array',
        ]);

        $class = ClassModel::create(['name' => $validated['name']]);

        if ($request->has('users')) {
            $class->users()->attach($request->users);
        }

        return redirect()->route('admin.classes.index')
            ->with('success', 'Classe créée avec succès.');
    }

    public function edit(ClassModel $class)
    {
        $teachers = User::where('role', 'teacher')->get();
        $learners = User::where('role', 'learner')->get();
        return view('admin.classes.edit', compact('class', 'teachers', 'learners'));
    }

    public function update(Request $request, ClassModel $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'users' => 'array',
        ]);

        $class->update(['name' => $validated['name']]);

        if ($request->has('users')) {
            $class->users()->sync($request->users);
        }

        return redirect()->route('admin.classes.index')
            ->with('success', 'Classe mise à jour avec succès.');
    }

    public function destroy(ClassModel $class)
    {
        $class->delete();

        return redirect()->route('admin.classes.index')
            ->with('success', 'Classe supprimée avec succès.');
    }
}
