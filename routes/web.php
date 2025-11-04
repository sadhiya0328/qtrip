<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CityController;



Route::get('/', [CityController::class, 'loadCityData']);
Route::get('/place/{id}',[CityController::class, 'place']);
Route::get('/details/{id}', [CityController::class, 'details']); 
