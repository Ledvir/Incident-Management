<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\LevelController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectUserController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/report', function () {
    return view('report');
});



Route::get('/dashboard', [HomeController::class, 'index'])->middleware('auth')->name('dashboard');
Route::get('/select/project/{id}', [HomeController::class, 'selectProject'])->middleware('auth');

// Incident
Route::get('/report', [IncidentController::class, 'create'])->middleware('auth')->name('report');
Route::post('/report', [IncidentController::class, 'store'])->middleware('auth');

Route::get('/incidence/{id}/edit', [IncidentController::class, 'edit'])->middleware('auth');
Route::post('/incidence/{id}/edit', [IncidentController::class, 'update'])->middleware('auth');

Route::get('/see/{id}', [IncidentController::class, 'show'])->middleware('auth');

Route::get('/incidence/{id}/attend', [IncidentController::class, 'attend'])->middleware('auth');
Route::get('/incidence/{id}/solve', [IncidentController::class, 'solve'])->middleware('auth');
Route::get('/incidence/{id}/open', [IncidentController::class, 'open'])->middleware('auth');
Route::get('/incidence/{id}/derive', [IncidentController::class, 'derive'])->middleware('auth');

// Message
Route::post('/messages', [MessageController::class, 'store'])->middleware('auth');

Route::middleware([Admin::class])->group(function () {
    // User
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/user/{id}', [UserController::class, 'edit']);
    Route::post('/user/{id}', [UserController::class, 'update']);
    Route::get('/user/{id}/delete', [UserController::class, 'delete']);

    // Project
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::get('/project/{id}', [ProjectController::class, 'edit']);
    Route::post('/project/{id}', [ProjectController::class, 'update']);
    Route::get('/project/{id}/delete', [ProjectController::class, 'delete']);
    Route::get('/project/{id}/restore', [ProjectController::class, 'restore']);

    // Category
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::post('/category/edit', [CategoryController::class, 'update']);
    Route::get('/category/{id}/delete', [CategoryController::class, 'delete']);

    // Level
    Route::post('/levels', [LevelController::class, 'store']);
    Route::post('/level/edit', [LevelController::class, 'update']);
    Route::get('/level/{id}/delete', [LevelController::class, 'delete']);

    // Project User
    Route::post('/project-user', [ProjectUserController::class, 'store']);
    Route::get('/project-user/{id}/delete', [ProjectUserController::class, 'delete']);

    Route::get('/config', [ConfigurationController::class, 'index']);
});

Route::middleware('api')->group(function () {
    Route::get('/api/project/{id}/levels', [LevelController::class, 'byProject']);
});