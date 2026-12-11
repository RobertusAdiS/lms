<?php

use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\ClassroomJoinController;
use App\Http\Controllers\MaterialController;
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

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
