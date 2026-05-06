<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SheetController;
use App\Http\Controllers\QuestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [SheetController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('sheets', SheetController::class)->except(['show']);
    Route::get('/sheets/{sheet}/builder', [SheetController::class, 'builder'])->name('sheets.builder');
    Route::get('/sheets/{sheet}/print', [SheetController::class, 'print'])->name('sheets.print');

    Route::post('/sheets/{sheet}/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');
});

require __DIR__.'/auth.php';
