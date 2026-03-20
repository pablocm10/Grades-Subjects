<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GradeController;

Route::get('/', [GradeController::class, 'index'])->name('subjects.index');
Route::post('/subjects', [GradeController::class, 'storeSubject'])->name('subjects.store');
Route::get('/subjects/{subject}', [GradeController::class, 'show'])->name('subjects.show');
Route::post('/subjects/{subject}/grades', [GradeController::class, 'storeGrade'])->name('grades.store');
Route::delete('/grades/{grade}', [GradeController::class, 'destroyGrade'])->name('grades.destroy');