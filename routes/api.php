<?php

use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\PositionController;
use Illuminate\Support\Facades\Route;

Route::resource('dashboard', DashboardController::class);
Route::resource('department', DepartmentController::class);
Route::resource('position', PositionController::class);
Route::resource('employee', EmployeeController::class);
