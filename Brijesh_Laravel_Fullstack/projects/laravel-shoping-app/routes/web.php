<?php
/* service container  : each service container are bootstraped (registered services inside of)
    ex: config/app.php   
// service provider : if we used all services using use App\Http\Controllers\AboutUsController;
*/
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\AddEmployeeController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\admin\AdminLoginController;
use App\Http\Controllers\admin\AdminDashboardController;
use App\Http\Controllers\admin\AdminAddCategoryController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/',function(){

//     return "<h1 align='center'>Hello world</h1>";
// });
// Route::get('/about-us',function(){
//     return "<h1 align='center'>About us</h1>";
// });
// basics routes
// Route::get('/our-services',function(){
//     return view('services');
// });
// routes parameters
//http://127.0.0.1:8000/products-details/1
// Route::get('/products-details/{id}',function($id){
//     echo "The products is :".$id;
// });
// named routes 
// Route::get('/about-us',[AboutUsController::class,'index']);
// // Route::get('/',[AboutUsController::class,'index'])->name('profile');
// Route::get('/profile',[AboutUsController::class,'index'])->name('profiledata');
// Routing for add employee management systems
// Route::get('/',[AddEmployeeController::class,'index']);
// Route::post('/',[AddEmployeeController::class,'store']);

// ecommerce customer panel routing
Route::get('/',[HomeController::class,'index']);
// Route::get('/',[AdminAddCategoryController::class,'shwcategory']);
Route::get('/contact-us',[ContactUsController::class,'index']);
Route::post('/contact-us',[ContactUsController::class,'store']);
// add employee routing here
Route::get('/showdata',[AddEmployeeController::class,'show']);
Route::get('/showdata/{id}',[AddEmployeeController::class,'destroy']);
Route::get('/editemployee/{id}',[AddEmployeeController::class,'edit']);
Route::post('/editemployee/{id}',[AddEmployeeController::class,'update']);
// Routing for admin employee management systems
Route::get('/admin-login',[AdminLoginController::class,'index']);
Route::get('/admin-login/admin-dashboard',[AdminDashboardController::class,'index']);
Route::get('/admin-login/add-category',[AdminAddCategoryController::class,'index']);
Route::post('/admin-login/add-category',[AdminAddCategoryController::class,'store']);
Route::get('/admin-login/manage-category',[AdminAddCategoryController::class,'show']);
Route::get('/admin-login/manage-category/{id}',[AdminAddCategoryController::class,'destroy']);
Route::get('/admin-login/manage-contact',[ContactUsController::class,'show']);