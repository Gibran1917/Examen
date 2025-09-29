<?php



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CancionController;
use App\Http\Controllers\CantanteController;

Route::get('/canciones', [CancionController::class, 'readall']);
Route::post('/canciones', [CancionController::class, 'create']);
Route::get('/canciones/{id}', [CancionController::class, 'readone']);
Route::put('/canciones/{id}', [CancionController::class, 'update']);
Route::delete('/canciones/{id}', [CancionController::class, 'delete']);

Route::get('/cantantes', [CantanteController::class, 'readall']);
Route::post('/cantantes', [CantanteController::class, 'create']);
Route::get('/cantantes/{id}', [CantanteController::class, 'readone']);
Route::put('/cantantes/{id}', [CantanteController::class, 'update']);
Route::delete('/cantantes/{id}', [CantanteController::class, 'delete']);