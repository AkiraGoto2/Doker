<?php

use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QuizController::class, 'index']);

Route::post('/answer', [QuizController::class, 'answer']);

Route::get('/next', [QuizController::class, 'next']);
Route::get('/back', [QuizController::class, 'back']);

Route::get('/restart', [QuizController::class, 'restart']);
