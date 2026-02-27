<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\FaculteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1️⃣ Routes publiques

Route::post('etudiants/inscription', [EtudiantController::class, 'inscription']);

Route::post('register', [AuthController::class, 'register']); 
Route::post('login', [AuthController::class, 'login']); 

// Route publique pour inscription des étudiants

// 2️⃣ Routes protégées
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('facultes', FaculteController::class);

    // Etudiants sauf store
    Route::apiResource('etudiants', EtudiantController::class);

    Route::post('/logout', [AuthController::class, 'logout']);
}); // <-- attention à ce dernier point-virgule et accolade