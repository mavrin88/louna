<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\BuildingController;
use App\Http\Controllers\Api\OrganizationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth.apikey')->group(function () {

    // Организации
    Route::get('/organizations/by-building/{buildingId}', [OrganizationController::class, 'byBuilding']);
    Route::get('/organizations/by-activity/{activityId}', [OrganizationController::class, 'byActivity']);
    Route::get('/organizations/by-name', [OrganizationController::class, 'searchByName']);
    Route::get('/organizations/by-coordinates', [OrganizationController::class, 'byCoordinates']);
    Route::get('/organizations/{id}', [OrganizationController::class, 'show']);

    // Здания
    Route::get('/buildings', [BuildingController::class, 'show']);

    // Деятельность
    Route::post('/activities', [ActivityController::class, 'store']);
});
