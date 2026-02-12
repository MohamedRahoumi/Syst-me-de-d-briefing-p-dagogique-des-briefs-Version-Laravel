<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\SprintController;
use App\Http\Controllers\Admin\CompetenceController;
use App\Http\Controllers\Admin\BriefController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('classes', ClassController::class)->parameters(['classes' => 'class']);
    Route::resource('sprints', SprintController::class);
    Route::resource('competences', CompetenceController::class);
    Route::resource('briefs', BriefController::class)->except(['create', 'store', 'show']);
});

Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Teacher\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('briefs', \App\Http\Controllers\Teacher\BriefController::class);
    Route::get('/briefs/{brief}/evaluate/{learner}', [\App\Http\Controllers\Teacher\EvaluationController::class, 'create'])->name('briefs.evaluate');
    Route::post('/briefs/{brief}/evaluate/{learner}', [\App\Http\Controllers\Teacher\EvaluationController::class, 'store'])->name('briefs.store_evaluation');
});

Route::middleware(['auth', 'role:learner'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Student\BriefController::class, 'index'])->name('dashboard'); 
    Route::get('/briefs', [\App\Http\Controllers\Student\BriefController::class, 'index'])->name('briefs.index');
    Route::get('/briefs/{brief}', [\App\Http\Controllers\Student\BriefController::class, 'show'])->name('briefs.show');
    Route::post('/briefs/{brief}/submit', [\App\Http\Controllers\Student\BriefController::class, 'store'])->name('briefs.submit');
});

