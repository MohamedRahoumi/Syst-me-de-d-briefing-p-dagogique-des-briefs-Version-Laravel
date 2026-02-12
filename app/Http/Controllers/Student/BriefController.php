<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BriefController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // Get user's classes
        $classes = $user->classes()->pluck('classes.id');
        
        $briefs = Brief::with([
                'sprint',
                'deliveries' => function($query) use ($user) {
                    $query->where('user_id', $user->id);
                }
            ])
            ->whereHas('sprint', function($query) use ($classes) {
                $query->whereIn('class_id', $classes);
            })
            ->get();

        return view('student.briefs.index', compact('briefs'));
    }

    public function show(Brief $brief)
    {
        // Add authorization check if needed (ensure brief belongs to student's class)
        
        $delivery = Delivery::where('brief_id', $brief->id)
            ->where('user_id', Auth::id())
            ->first();

        // Load evaluations with competence information
        $evaluations = $brief->evaluations()
            ->where('learner_id', Auth::id())
            ->with('competence')
            ->get();

        // Load brief competences for display
        $brief->load('competences', 'sprint');

        return view('student.briefs.show', compact('brief', 'delivery', 'evaluations'));
    }

    public function store(Request $request, Brief $brief)
    {
        $request->validate([
            'content' => 'required|string', // Assuming it's a link or text
        ]);

        Delivery::updateOrCreate(
            [
                'brief_id' => $brief->id,
                'user_id' => Auth::id(),
            ],
            [
                'content' => $request->content,
                'status' => 'submitted',
            ]
        );

        return redirect()->route('student.briefs.show', $brief)->with('success', 'Livrable envoyé avec succès.');
    }
}
