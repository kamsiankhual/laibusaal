<?php

use App\Http\Controllers\Api\CitiesController;
use App\Http\Controllers\Api\CountriesController;
use App\Http\Controllers\Api\RegionsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function(){
    
    Route::apiResource('/countries',CountriesController::class);

    Route::apiResource('/cities',CitiesController::class);
    Route::get('/filter/cities/{filter}',[CitiesController::class,'getcitybyregionid']);

    Route::apiResource('/regions',RegionsController::class);
    Route::get('/filter/regions/{filter}',[RegionsController::class,'getregionbycountryid']);

});