<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\PemainController;

Route::get('/pemain', [PemainController::class, 'index']);
Route::get('/pemain/create', [PemainController::class, 'create']);
Route::post('/pemain', [PemainController::class, 'store']);
