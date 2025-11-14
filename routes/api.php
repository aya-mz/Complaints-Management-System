<?php

use App\Http\Controllers\AuthAdminsController;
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
Route::post('/AdminLogin',[AuthAdminsController::class,'login']);
Route::middleware(['auth:sanctum','ensure.admin'])->group(function () {
    Route::get('/check',[Controller::class,'admin']);
});

Route::post('Login',[AuthUsersController::class,'Login']);
Route::middleware(['auth:sanctum','ensure.user'])->group(function(){
    Route::get('/UserCheck',[Controller::class,'user']);
});

Route::middleware(['auth:sanctum','ensure.employee'])->group(function(){
});