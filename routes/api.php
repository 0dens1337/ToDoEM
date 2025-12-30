<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('tasks')->name('.tasks')->group(function () {
    Route::get('/', [TaskController::class, 'index'])->name('index');
    Route::get('/{task}/show', [TaskController::class, 'show'])->name('show');
    Route::post('/create', [TaskController::class, 'store'])->name('store');
    Route::patch('/{task}/update', [TaskController::class, 'update'])->name('update');
    Route::delete('/{task}/delete', [TaskController::class, 'delete'])->name('delete');
});


