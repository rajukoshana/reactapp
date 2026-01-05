<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;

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

Route::get('/', function () {
    return view('pages/home');
});
Route::get('/contact', function () {
    return view('pages/contact');
});



//Route::get('login','App\Http\Controllers\Userscontroller@login')->name('login');
Route::get('/login', [Userscontroller::class, 'login'])->name('login');
Route::get('/signup', [Userscontroller::class, 'signup']);

//Route::get('signup','App\Http\Controllers\Userscontroller@signup');

Route::post('users/login_check',[UsersController::class,'login_check']);

//[SeriesController::class, 'listarSeries']
Route::get('/search',function(){
    return view('pages/search');
});
Route::get('/search', 'App\Http\Controllers\ProductsController@fetchrides');
Route::get('/search/{param}', 'App\Http\Controllers\ProductsController@fetchrides')->where('param','[\w\s\-_\/]+');

Route::post('products/add', 'App\Http\Controllers\ProductsController@addproduct');
Route::post('users/store', 'App\Http\Controllers\UsersController@store');

Route::middleware(['auth'])->group(function(){
Route::get('/fetchregions', 'App\Http\Controllers\ProductsController@fetchregions');
Route::get('/fetchstate', 'App\Http\Controllers\ProductsController@fetchstate');
Route::get('/publishride',function(){
    return view('pages/publishride');
});
Route::get('/dashboard', 'App\Http\Controllers\UsersController@dashboard');
Route::get('/logout','App\Http\Controllers\UsersController@logout');
});
