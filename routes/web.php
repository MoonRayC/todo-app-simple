<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
    Route::get('/projects-copy', function () {
        return Inertia::render('Projects/IndexCopy');
    })->name('project-copy');
    Route::get('/attributes', function () {
        return Inertia::render('Attributes/Index');
    })->name('attributes');

    Route::get('/projects', [ProjectController::class, 'index'])
        ->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])
        ->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])
        ->name('projects.store');
    Route::get('/projects/{id}', [ProjectController::class, 'show'])
        ->name('projects.show');

    Route::post('/users/check-email', [UserController::class, 'checkEmail'])
        ->name('users.checkEmail');

    Route::get('/my-tasks', function () {
        return Inertia::render('Tasks');
    })->name('my-tasks');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/teams.php';
require __DIR__ . '/members.php';
