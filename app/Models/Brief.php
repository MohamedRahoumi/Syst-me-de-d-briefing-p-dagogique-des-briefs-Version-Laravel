<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brief extends Model
{
    use HasFactory;

    protected $fillable = [
        'sprint_id',
        'title',
        'description',
        'estimated_duration',
        'type',
    ];

    // Relationships
    public function sprint()
    {
        return $this->belongsTo(Sprint::class);
    }

    public function competences()
    {
        return $this->belongsToMany(Competence::class, 'brief_competence');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }
}
