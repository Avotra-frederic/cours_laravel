<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;



Route::name("home.")->controller(HomeController::class)->group(function(){
    Route::get("/","index")->name("index");
    Route::get("/posts","posts")->name("posts");
    Route::get("/posts/{id}","details")->name("details");
    Route::get("/notification","notification")->name("notification");
});


Route::name("notification.")->prefix("notification")->controller(NotificationController::class)->group(function(){
    Route::get("/read/{id}","markAsRead")->name("markAsRead");
    Route::get("/allRead","markAllAsRead")->name("markAllAsRead");
});

Route::name("auth.")->prefix("auth")->controller(AuthController::class)->group(function(){
    Route::match(["post","get"],"/login","index")->name("login")->middleware("guest");
    Route::get("/register","register")->name("register")->middleware("guest");
    Route::post("/create","store")->name("create.user");
    Route::post("/auth","login")->name("auth");
    Route::get("/logout","logout")->name("logout");

});

Route::name("admin")->prefix("admin")->middleware(["auth"])->resource("post",PostController::class);



