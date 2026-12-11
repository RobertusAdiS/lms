<?php

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ClassroomJoinController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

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

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
