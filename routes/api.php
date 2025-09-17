<?php

use App\Http\Controllers\Phone6Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/add-user', [Phone6Controller::class, 'addUser']);
Route::post('/update-user/{id}', [Phone6Controller::class, 'updateUser']);
Route::post('/delete-user/{id}', [Phone6Controller::class, 'deleteUser']);
Route::get('/get-all-users', [Phone6Controller::class, 'getAllUser']);
