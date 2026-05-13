<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/', [MenuController::class, 'welcome']);
Route::get('/login', [MenuController::class, 'login']);
Route::get('/menu', [MenuController::class, 'menu']);
Route::get('/cart', [MenuController::class, 'cart']);
