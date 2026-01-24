<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController; // Vérifie bien cette ligne
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Artisan;


// La route doit être écrite comme ceci :
Route::get('/courses', [CourseController::class, 'index']);

Route::post('/register', [AuthController::class, 'register']);

Route::get('/migrate-db', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh --force');
    return "Base de données réinitialisée et tables créées !";
});


Route::get('/init-db', function () {
    try {
        Artisan::call('migrate:fresh', ['--force' => true]);
        return "Succès : Les tables ont été créées !";
    } catch (\Exception $e) {
        return "Erreur : " . $e->getMessage();
    }
});