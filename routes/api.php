<?php

use Illuminate\Support\Facades\Route;

Route::post('/cars', [CarsController::class, 'index']);
