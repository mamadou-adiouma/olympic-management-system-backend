<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AthleteController;
use App\Http\Controllers\DisciplineController;
use App\Http\Controllers\EpreuveController;
use App\Http\Controllers\ResultatController;
use App\Http\Controllers\MedailleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SoapTestController;

// Dashboard & Statistiques
Route::get('dashboard/stats', [DashboardController::class, 'stats']);

// Ressources API principales
Route::apiResource('athletes', AthleteController::class);
Route::apiResource('disciplines', DisciplineController::class);
Route::get('disciplines/{id}/athletes', [DisciplineController::class, 'getAthletes']);
Route::apiResource('epreuves', EpreuveController::class);

// Résultats
Route::get('resultats', [ResultatController::class, 'index']);
Route::post('resultats', [ResultatController::class, 'store']);
Route::get('resultats/epreuve/{epreuveId}/podium', [ResultatController::class, 'getPodiumByEpreuve']);

// Médailles & Pays
Route::get('medailles', [MedailleController::class, 'tableau']);
Route::get('medailles/tableau', [MedailleController::class, 'tableau']);
Route::post('medailles/attribuer', [MedailleController::class, 'attribuer']);
Route::get('countries', [MedailleController::class, 'countries']);


// SOAP TEST
Route::get('/soap-test', [SoapTestController::class, 'test']);
