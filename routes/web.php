<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
Route::get('/student/create',[StudentController::class,'create']);
Route::get('/student/view',[StudentController::class,'get']);
Route::post('/student/save',[StudentController::class,'save']);
Route::get('/student/{id}/edit',[StudentController::class,'edit']);
Route::get('/student/{id}/delete',[StudentController::class,'delete']);
Route::get('/student/{id}/lock',[StudentController::class,'lock']);
Route::get('/login', [AuthController::class, 'showLogin']);

Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout']);