<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'brief_id',
        'user_id',
        'content',
        'status',
        'teacher_comment',
    ];

    public function brief()
    {
        return $this->belongsTo(Brief::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
