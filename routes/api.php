<?php

use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DistrictController;

Route::apiResource('provinces', ProvinceController::class);
Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
Route::apiResource('cities', CityController::class);
Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);
Route::apiResource('districts', DistrictController::class);