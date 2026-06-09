<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->middleware('can:users.view')->name('users.index');
    Route::get('/users/list', [UserController::class, 'list'])->middleware('can:users.view')->name('users.list');

    Route::middleware('can:users.import')->group(function () {
        Route::get('/users/template', [UserController::class, 'template'])->name('users.template');
        Route::post('/users/import/chunk', [UserController::class, 'uploadChunk'])->name('users.import.chunk');
        Route::post('/users/import/start', [UserController::class, 'startImport'])->name('users.import.start');
        Route::get('/users/import/{id}/progress', [UserController::class, 'importProgress'])->name('users.import.progress');
    });

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->middleware('can:users.edit')->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('can:users.edit')->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('can:users.delete')->name('users.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
