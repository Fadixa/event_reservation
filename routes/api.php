<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Event Reservation
|--------------------------------------------------------------------------
|
| Middleware utilisés :
|   auth:sanctum          → Vérifie le token Sanctum (Bearer token)
|   organisateur          → Alias de RestrictToOrganizer (rôle = organisateur)
|
*/

// ── Auth (public) ────────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// ── Routes authentifiées ─────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // Tableau de bord JSON
    Route::get('/dashboard', [ReservationController::class, 'dashboard']);

    // Événements (lecture publique pour les authentifiés)
    Route::get('/evenements',      [EvenementController::class, 'index']);
    Route::get('/evenements/{evenement}', [EvenementController::class, 'show']);

    // Réservations — tout utilisateur authentifié
    Route::get('/reservations',          [ReservationController::class, 'index']);
    Route::post('/reservations',         [ReservationController::class, 'store']);
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show']);
    Route::get('/mes-reservations',      [ReservationController::class, 'mesReservations']);

    // ── Routes organisateurs (auth:sanctum + RestrictToOrganizer) ────────
    Route::middleware('organisateur')->group(function () {

        // Gestion des événements
        Route::post('/evenements',                [EvenementController::class, 'store']);
        Route::put('/evenements/{evenement}',     [EvenementController::class, 'update']);
        Route::delete('/evenements/{evenement}',  [EvenementController::class, 'destroy']);

        // Mise à jour du statut d'une réservation
        Route::put('/reservations/{reservation}/statut', [ReservationController::class, 'updateStatut']);
    });
});
