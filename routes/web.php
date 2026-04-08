<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GrupoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/grupo1', [GrupoController::class, 'index']);
Route::get('/twice', [GrupoController::class, 'twice']);

