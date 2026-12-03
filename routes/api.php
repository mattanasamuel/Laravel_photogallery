<?php

use App\Http\Controllers\Api\V1\AlbumController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\PhotoController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
/*
Route::get('/user', static function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum'); //protegge le rotte da utenti non autenticati
*/
Route::group(['middleware' => ['auth:sanctum']], static function(){
    Route::resource('users', UserController::class); //naming convention al plurale
    Route::resource('categories', CategoryController::class);
    Route::resource('albums', AlbumController::class);
    Route::resource('photos', PhotoController::class);
});



