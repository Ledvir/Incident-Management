<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Middleware\Admin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/report', function () {
    return view('report');
});

Route::get('/report', [CategoryController::class, 'getReport'])->name('report');
Route::post('/report', [CategoryController::class, 'postReport']);

Route::middleware([Admin::class])->group(function () {
    // Users
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/user/{id}', [UserController::class, 'edit']);
    Route::post('/user/{id}', [UserController::class, 'update']);
    Route::get('/user/{id}/delete', [UserController::class, 'delete']);

    // Projects
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::get('/project/{id}', [ProjectController::class, 'edit']);
    Route::post('/project/{id}', [ProjectController::class, 'update']);
    Route::get('/project/{id}/delete', [ProjectController::class, 'delete']);
    Route::get('/project/{id}/restore', [ProjectController::class, 'restore']);

    Route::get('/projecs', [ProjectController::class, 'index']);
    Route::get('/config', [ConfigurationController::class, 'index']);
});
