<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\PostControllerApi;
use Illuminate\Support\Facades\Route;

Route::resource("post",PostControllerApi::class);
Route::post("/login",[AuthApiController::class,"login"]);
Route::middleware("auth:sanctum")->group(function(){
    Route::post("/logout",[AuthApiController::class,"logout"]);
});