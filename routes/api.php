<?php

use App\Http\Controllers\CarsController;
use Illuminate\Support\Facades\Route;

Route::post('/cars', [CarsController::class, 'index']);
