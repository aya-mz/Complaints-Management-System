<?php

use App\Http\Controllers\AuthAdminsController;
use App\Http\Controllers\AuthEmployeesController;
use App\Http\Controllers\AuthUsersController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use function PHPUnit\Framework\returnValue;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

//-------------------admin Api----------------------------
Route::post('/AdminLogin',[AuthAdminsController::class,'login']);
Route::middleware(['auth:sanctum','ensure.admin'])->group(function () {
    Route::get('/AdminLogout',[AuthAdminsController::class,'logout']);
    Route::get('/check',[Controller::class,'admin']);
});

//-------------------users Api----------------------------
Route::post('Register',[AuthUsersController::class,'Register']);
Route::post('Register/SendOTP',[AuthUsersController::class,'SendOTP']);
Route::post('Register/ReSendOTP',[AuthUsersController::class,'ReSendOTP']);
Route::post('Login',[AuthUsersController::class,'Login']);
Route::post('Login/SendOTP',[AuthUsersController::class,'SendOTP']);
Route::post('Login/ReSendOTP',[AuthUsersController::class,'ReSendOTP']);
Route::middleware(['auth:sanctum','ensure.user'])->group(function(){
    Route::get('/logout',[AuthUsersController::class,'logout']);
    Route::get('/UserCheck',[Controller::class,'user']);
});

//-------------------employees Api------------------------------
Route::post('/EmployeeLogin',[AuthEmployeesController::class,'Login']);
Route::middleware(['auth:sanctum','ensure.employee'])->group(function(){
    Route::get('/EmployeeLogout',[AuthEmployeesController::class,'logout']);
});