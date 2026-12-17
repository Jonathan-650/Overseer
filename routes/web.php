<?php

use Illuminate\Support\Facades\Route;

// Controller

// Call the controller
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\AnimalInfoController;
use App\Http\Controllers\EventPageController;
use App\Http\Controllers\LoginController;

Route::prefix('/')->group(function () {
    //no more animal

    // Define the endpoint
    Route::get('/homepage', [HomepageController::class, 'index']);
    Route::get('/animal_info', [AnimalInfoController::class, 'index']);
    Route::get('/event', [EventPageController::class, 'index']);
    Route::get('/login', [LoginController::class, 'index']);
});