<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

Route::get('/', [TaskController::class, 'display']);   // FIXED
Route::post('/register', [UserController::class,'register']);
Route::post('/login', [UserController::class,'login']);
Route::post('/logout', [UserController::class,'logout']);
Route::post('/index',[TaskController::class,'index']);
Route::get('/display',[TaskController::class,'display']);
Route::get('/edit-task/{task}',[TaskController::class,'showEditScreen']);
Route::post('/edit-task/{task}',[TaskController::class,'editTask']);
Route::delete('/delete-task/{task}',[TaskController::class,'deleteTask']);
