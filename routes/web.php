<?php
use App\Models\User;
use App\Http\Controllers\checkAuth;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReclamationController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\CategorieController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/front');
});


Route::get('/front', function () {
    return view('front');
});


Route::get('/admin', function () {
    return view('admin');
})->middleware('checkAdmin');



Route::get('/agent', function () {
    return view('agent.dashboard');
})->middleware('checkAgent');



Route::get('/client', function () {
    return view('client');
})->middleware('checkClient');



Route::post('/front', [checkAuth::class, 'login']);
Route::post('/logout', [checkAuth::class, 'logout']);

Route::get('/validate',function(){
    $id=session('user_id');
    if($id==Null){
        return redirect('/front');
    }
    $user=User::find($id);
    return view('validate', ['utilisateur' => $user]);
});



Route::get('/register',[RegisterController::class,'showRegistrationForm']);
Route::post('/register', [RegisterController::class, 'register']);


Route::get('/reclamations/create', [ReclamationController::class, 'create'])->middleware('checkClient');
Route::post('/reclamations', [ReclamationController::class, 'store'])->middleware('checkClient');

Route::get('/mes-reclamations', [ReclamationController::class, 'index'])->middleware('checkClient');
Route::get('/admin/reclamations', [ReclamationController::class, 'adminIndex'])->middleware('checkAdmin');

Route::get('/agents/create', [AgentController::class, 'create'])->middleware('checkAdmin');

Route::post('/agents', [AgentController::class, 'store'])->middleware('checkAdmin');
Route::get('/agents', [AgentController::class, 'liste'])->middleware('checkAdmin');
Route::get('/agents/{id}/edit', [AgentController::class, 'edit'])->middleware('checkAdmin');
Route::put('/agents/{id}', [AgentController::class, 'update'])->middleware('checkAdmin');

Route::get('/agent/reclamations', [AgentController::class, 'index'])->middleware('checkAgent');
Route::post('/agent/reclamations/{id}/demarrer', [AgentController::class, 'demarrer'])->middleware('checkAgent');
Route::post('/agent/reclamations/{id}/resoudre', [AgentController::class, 'resoudre'])->middleware('checkAgent');
Route::post('/client/reclamations/{id}/confirmer', [ReclamationController::class, 'confirmer'])->middleware('checkClient');
Route::post('/reclamations/{id}/confirmer', [ReclamationController::class, 'confirmer'])->middleware('checkClient');
Route::delete('/agents/{id}', [AgentController::class, 'supprimer'])->middleware('checkAdmin');
Route::post('/agent/reclamations/{id}/repondre', [AgentController::class, 'repondre'])->middleware('checkAgent');
Route::post('/reclamations/{id}/repondre', [ReclamationController::class, 'repondre'])->middleware('checkClient');

Route::get('/categories', [CategorieController::class, 'index'])->middleware('checkAdmin');
Route::post('/categories', [CategorieController::class, 'store'])->middleware('checkAdmin');
Route::post('/categories/{id}', [CategorieController::class, 'update'])->middleware('checkAdmin');
Route::post('/categories/{id}/supprimer', [CategorieController::class, 'supprimer'])->middleware('checkAdmin');
Route::get('/categories/create', [CategorieController::class, 'create'])->middleware('checkAdmin');
Route::get('/categories/{id}/edit', [CategorieController::class, 'edit'])->middleware('checkAdmin');