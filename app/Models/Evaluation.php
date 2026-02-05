<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'learner_id',
        'brief_id',
        'competence_id',
        'mastery_level',
        'comment',
        'evaluated_by',
    ];

    // Relationships
    public function learner()
    {
        return $this->belongsTo(User::class, 'learner_id');
    }

    public function brief()
    {
        return $this->belongsTo(Brief::class);
    }

    public function competence()
    {
        return $this->belongsTo(Competence::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluated_by');
    }
}
