<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ClassCleaningDutyController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnnouncementController;

Route::prefix('/v1/class_cleaning_duty')->group(function () {
    Route::get('/', [ClassCleaningDutyController::class, 'getAllClassCleaningDuty']);
    Route::post('/', [ClassCleaningDutyController::class, 'createClassCleaningDuty']);
    Route::middleware('auth.token')->group(function(){
        Route::delete('/{id}' , [ClassCleaningDutyController::class, 'deleteClassCleaningDuty']);
        Route::put('/{id}' , [ClassCleaningDutyController::class, 'updateClassCleaningDuty']);
    });
});

Route::prefix('/v1/event')->group(function () {
    Route::get('/', [EventController::class, 'getAllEvent']);
    Route::post('/', [EventController::class, 'createEvent']);
    Route::delete('/{id}' , [EventController::class, 'deleteEvent']);
    Route::put('/{id}' , [EventController::class, 'updateEvent']);
});

Route::prefix('/v1/auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

Route::prefix('/v1/announcement')->group(function () {
    Route::delete('/{id}', [AnnouncementController::class, 'deleteAnnouncement']);
    Route::put('/{id}', [AnnouncementController::class, 'updateAnnouncement']);
    Route::get('/', [AnnouncementController::class, 'getAllAnnouncement']);
    Route::post('/', [AnnouncementController::class, 'createAnnouncement']);
});
