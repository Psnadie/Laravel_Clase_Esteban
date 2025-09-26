<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home;
use App\Http\Controllers\PostController;

## Asi se pueden asignar los controladores a las rutas
Route::get('/', [Home::class, 'index']);

Route::get('/saludo', [PostController::class, 'index']);

Route::get('/saludo/{variable}', [PostController::class, 'show']);