<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'name',
    ];

    // Relationships
    public function users()
    {
        return $this->belongsToMany(User::class, 'class_user', 'class_id', 'user_id');
    }

    public function teachers()
    {
        return $this->belongsToMany(User::class, 'class_user', 'class_id', 'user_id')
            ->where('role', 'teacher');
    }

    public function learners()
    {
        return $this->belongsToMany(User::class, 'class_user', 'class_id', 'user_id')
            ->where('role', 'learner');
    }

    public function sprints()
    {
        return $this->hasMany(Sprint::class, 'class_id');
    }
}
