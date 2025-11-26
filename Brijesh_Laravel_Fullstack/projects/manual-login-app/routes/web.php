<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!

*/
// load login and register did manual login by auth
// load register
Route::get('/',[AuthController::class,'index']);
Route::post('/',[AuthController::class,'authLogin']);
Route::get('/register',[AuthController::class,'registration']);
Route::post('/register',[AuthController::class,'create']);
Route::get('/dashboard',[AuthController::class,'dashboard']);
Route::get('/logout',[AuthController::class,'logout']);
