<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ReclamationController;
use App\Http\Controllers\RegisterController;
use App\Models\Reclamation;
use Illuminate\Support\Facades\Route;

/* ------------------------------ Public ------------------------------ */
Route::redirect('/', '/front');

Route::get('/front', [AuthController::class, 'showLogin']);
// throttle:5,1 -> 5 tentatives de connexion par minute (anti force brute)
Route::post('/front', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/register', [RegisterController::class, 'showRegistrationForm']);
Route::post('/register', [RegisterController::class, 'register']);

/* ------------------------------ Client ------------------------------ */
Route::middleware('role:client')->group(function () {
    Route::view('/client', 'client');
    Route::get('/reclamations/create', [ReclamationController::class, 'create']);
    Route::post('/reclamations', [ReclamationController::class, 'store']);
    Route::get('/mes-reclamations', [ReclamationController::class, 'index']);
    Route::post('/reclamations/{id}/repondre', [ReclamationController::class, 'repondre']);
    Route::post('/reclamations/{id}/confirmer', [ReclamationController::class, 'confirmer']);
});

/* ------------------------------ Agent ------------------------------- */
Route::middleware('role:agent')->group(function () {
    Route::view('/agent', 'agent.dashboard');
    Route::get('/agent/reclamations', [AgentController::class, 'index']);
    Route::post('/agent/reclamations/{id}/demarrer', [AgentController::class, 'demarrer']);
    Route::post('/agent/reclamations/{id}/repondre', [AgentController::class, 'repondre']);
    Route::post('/agent/reclamations/{id}/resoudre', [AgentController::class, 'resoudre']);
});

/* ------------------------------ Admin ------------------------------- */
Route::middleware('role:admin')->group(function () {
    Route::get('/admin', fn () => view('admin', [
        'parStatut' => Reclamation::selectRaw('statut, count(*) as total')->groupBy('statut')->pluck('total', 'statut'),
    ]));
    Route::get('/admin/reclamations', [ReclamationController::class, 'adminIndex']);

    Route::get('/agents', [AgentController::class, 'liste']);
    Route::get('/agents/create', [AgentController::class, 'create']);
    Route::post('/agents', [AgentController::class, 'store']);
    Route::get('/agents/{id}/edit', [AgentController::class, 'edit']);
    Route::put('/agents/{id}', [AgentController::class, 'update']);
    Route::delete('/agents/{id}', [AgentController::class, 'supprimer']);

    Route::get('/categories', [CategorieController::class, 'index']);
    Route::get('/categories/create', [CategorieController::class, 'create']);
    Route::post('/categories', [CategorieController::class, 'store']);
    Route::get('/categories/{id}/edit', [CategorieController::class, 'edit']);
    Route::put('/categories/{id}', [CategorieController::class, 'update']);
    Route::delete('/categories/{id}', [CategorieController::class, 'supprimer']);
});
