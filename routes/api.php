<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController; // Vérifie bien cette ligne
use App\Http\Controllers\AuthController;

// La route doit être écrite comme ceci :
Route::get('/courses', [CourseController::class, 'index']);

Route::post('/register', [AuthController::class, 'register']);