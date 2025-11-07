<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\cityController;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/city', [cityController::class, 'loadCityData']);

Route::get('/', [CityController::class, 'index']);

Route::get('/place/{city}',[CityController::class,'place'])->name('place');



Route::get('/adventure/{id}', [CityController::class, 'adventure'])->name('adventure.detail');



