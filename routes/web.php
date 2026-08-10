<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LugarController;



/**
*  Route::get('/', function () {
*    return view('welcome');
*   });
 */

/**
 * Rutas para los lugares turísticos
 */

Route::get('/', [LugarController::class, 'index'])->name('lugares.index');
Route::get('/lugares/{slug}', [LugarController::class, 'show'])->name('lugares.show');
