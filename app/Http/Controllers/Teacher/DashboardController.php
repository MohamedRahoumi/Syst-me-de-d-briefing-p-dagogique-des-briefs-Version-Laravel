<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brief;
use App\Models\Sprint;
use App\Models\Classe;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $briefs = Brief::latest()->take(5)->get(); // Adjust query to filter by teacher's classes if applicable
        $activeSprints = Sprint::all(); // Adjust logic
        
        return view('teacher.dashboard', compact('briefs', 'activeSprints'));
    }
}
