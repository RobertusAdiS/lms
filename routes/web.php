<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ClassroomJoinController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Classrooms: listing and viewing are shared (policy checks the role).
    Route::get('/classrooms', [ClassroomController::class, 'index'])->name('classrooms.index');

    // Classroom management is teacher-only.
    Route::middleware('role.teacher')->group(function () {
        Route::get('/classrooms/create', [ClassroomController::class, 'create'])->name('classrooms.create');
        Route::post('/classrooms', [ClassroomController::class, 'store'])->name('classrooms.store');
        Route::get('/classrooms/{classroom}/edit', [ClassroomController::class, 'edit'])->name('classrooms.edit');
        Route::put('/classrooms/{classroom}', [ClassroomController::class, 'update'])->name('classrooms.update');
        Route::delete('/classrooms/{classroom}', [ClassroomController::class, 'destroy'])->name('classrooms.destroy');
    });

    // Students join a classroom with its join code.
    Route::post('/classrooms/join', [ClassroomJoinController::class, 'store'])
        ->middleware('role.student')
        ->name('classrooms.join');

    // Shared classroom page: teacher owner or enrolled student (policy enforced).
    Route::get('/classrooms/{classroom}', [ClassroomController::class, 'show'])->name('classrooms.show');

    // Materials: teachers manage them, class members view them.
    Route::middleware('role.teacher')->group(function () {
        Route::get('/classrooms/{classroom}/materials/create', [MaterialController::class, 'create'])->name('materials.create');
        Route::post('/classrooms/{classroom}/materials', [MaterialController::class, 'store'])->name('materials.store');
        Route::get('/classrooms/{classroom}/materials/{material}/edit', [MaterialController::class, 'edit'])->scopeBindings()->name('materials.edit');
        Route::put('/classrooms/{classroom}/materials/{material}', [MaterialController::class, 'update'])->scopeBindings()->name('materials.update');
        Route::delete('/classrooms/{classroom}/materials/{material}', [MaterialController::class, 'destroy'])->scopeBindings()->name('materials.destroy');
    });

    Route::get('/classrooms/{classroom}/materials/{material}', [MaterialController::class, 'show'])
        ->scopeBindings()
        ->name('materials.show');

    // Assignments: teachers manage them, class members view them.
    Route::middleware('role.teacher')->group(function () {
        Route::get('/classrooms/{classroom}/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
        Route::post('/classrooms/{classroom}/assignments', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::get('/classrooms/{classroom}/assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->scopeBindings()->name('assignments.edit');
        Route::put('/classrooms/{classroom}/assignments/{assignment}', [AssignmentController::class, 'update'])->scopeBindings()->name('assignments.update');
        Route::delete('/classrooms/{classroom}/assignments/{assignment}', [AssignmentController::class, 'destroy'])->scopeBindings()->name('assignments.destroy');
    });

    Route::get('/classrooms/{classroom}/assignments/{assignment}', [AssignmentController::class, 'show'])
        ->scopeBindings()
        ->name('assignments.show');

    // Students submit (or resubmit) their work before the due date.
    Route::post('/assignments/{assignment}/submissions', [SubmissionController::class, 'store'])
        ->middleware('role.student')
        ->name('submissions.store');

    // Teachers grade submissions.
    Route::middleware('role.teacher')->group(function () {
        Route::get('/assignments/{assignment}/submissions', [GradeController::class, 'index'])->name('grades.index');
        Route::get('/submissions/{submission}', [GradeController::class, 'show'])->name('grades.show');
        Route::put('/submissions/{submission}/grade', [GradeController::class, 'update'])->name('grades.update');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
