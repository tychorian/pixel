<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\RegisteredUserController;

Route::get('/', [JobController::class,'index']);
//create job routes
Route::get('/jobs/create', [JobController::class,'create'])->middleware('auth');
Route::post('/jobs', [JobController::class,'store'])->middleware('auth');

//search routes
Route::get('/search', SearchController::class);
Route::get('/tags/{tag:name}', TagController::class);



//authentication routes
Route::get('/register', [RegisteredUserController::class, 'create'])->middleware('guest');
Route::post('/register',[RegisteredUserController::class, 'store'])->middleware('guest');

//login routes
Route::get('/login',[SessionController::class, 'create'])->middleware('guest');
Route::post('/login',[SessionController::class, 'store'])->middleware('guest');

Route::delete('/logout',[SessionController::class, 'destroy'])->middleware('auth');