<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brief;
use App\Models\User;
use App\Models\Evaluation;
use App\Models\Competence;

class EvaluationController extends Controller
{
    public function create(Brief $brief, User $learner)
    {
        // Ensure the learner belongs to the class of the sprint of the brief? 
        // For simplicity, just proceeding.
        
        $brief->load('competences');
        
        return view('teacher.evaluations.create', compact('brief', 'learner'));
    }

    public function store(Request $request, Brief $brief, User $learner)
    {
        $validated = $request->validate([
            'evaluations' => 'required|array',
            'evaluations.*.competence_id' => 'required|exists:competences,id',
            'evaluations.*.is_validated' => 'nullable|boolean',
            'teacher_comment' => 'nullable|string',
        ]);

        // Save global comment to Delivery
        // Find the delivery for this brief and learner
        $delivery = \App\Models\Delivery::firstOrCreate(
            ['brief_id' => $brief->id, 'user_id' => $learner->id],
            ['status' => 'evaluated'] // Default status if creating new
        );

        $delivery->teacher_comment = $validated['teacher_comment'] ?? null;
        $delivery->save();

        foreach ($validated['evaluations'] as $evalData) {
            $masteryLevel = isset($evalData['is_validated']) && $evalData['is_validated'] ? 'Validé' : 'Non validé';

            Evaluation::updateOrCreate(
                [
                    'brief_id' => $brief->id,
                    'learner_id' => $learner->id,
                    'competence_id' => $evalData['competence_id'],
                ],
                [
                    'mastery_level' => $masteryLevel,
                    'comment' => null, // No longer using per-competence comment
                    'evaluated_by' => auth()->id(),
                ]
            );
        }

        return redirect()->route('teacher.briefs.show', $brief)
            ->with('success', 'Évaluation enregistrée pour ' . $learner->name);
    }
}
