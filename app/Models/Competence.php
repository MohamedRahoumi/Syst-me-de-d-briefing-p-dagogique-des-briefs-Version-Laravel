<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competence extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'label',
    ];

    // Relationships
    public function briefs()
    {
        return $this->belongsToMany(Brief::class, 'brief_competence');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
