<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ClassModel;
use App\Models\Sprint;
use App\Models\Competence;
use App\Models\Brief;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'teachers' => User::where('role', 'teacher')->count(),
            'learners' => User::where('role', 'learner')->count(),
            'classes' => ClassModel::count(),
            'sprints' => Sprint::count(),
            'competences' => Competence::count(),
            'briefs' => Brief::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
