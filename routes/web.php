<?php

use App\Http\Controllers\CreateTaskController;
use App\Http\Controllers\DeleteTaskController;
use App\Http\Controllers\FetchTaskController;
use App\Http\Controllers\UpdateTaskController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->prefix('tasks')->group(function () {
    Route::get('/', FetchTaskController::class);
    Route::post('/', CreateTaskController::class);
    Route::put('/{id}', UpdateTaskController::class);
    Route::delete('/{id}', DeleteTaskController::class);
});

require __DIR__.'/settings.php';
