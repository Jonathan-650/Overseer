<?php

use Illuminate\Support\Facades\Route;

// Controller

// Call the controller
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\EventPageController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AnnouncementController;

Route::prefix('/')->group(function () {
    //no more animal

    // Define the endpoint
    Route::get('/homepage', [HomepageController::class, 'index']);
    Route::get('/event', [EventPageController::class, 'index']);
    Route::get('/announcement', [AnnouncementController::class, 'index']);
    Route::get('/login', [LoginController::class, 'index']);
});