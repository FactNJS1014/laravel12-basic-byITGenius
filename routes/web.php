<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EmployeesController;
use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/about', function () {
    return 'About Page';
});


//------
//Route Parameters
Route::get('/user/{id}', function ($id) {
    return 'User: ' . $id;
});

Route::get('posts/{post}/comments/{comment}', function ($postID, $commentID) {
    return 'Post:' . $postID . '<br>Comment:' . $commentID;
});

Route::get('member/{name?}', function ($name = null) {
    return 'Hello' . $name;
});

Route::get('category/{name}', function ($name) {
    return $name;
})->where('name', '[A-Za-z]+');

Route::get('group/{id}', function ($id) {
    return $id;
})->where('id','[0-9]+');

Route::get('product/{id}/{name}', function ($id, $name) {
    return 'Product ID:'.$id.'<br>Product name:'.$name;
})->where(['id' => '[0-9]+', 'name' => '[a-z]+']);

//------
//Named Routes
Route::get('guest/showroom/data/{name?}',function($name=null){
    return'Hello'.$name;
})->name('guestprofile');


//-----
//Route post put delete
Route::post('user/profile',function(){
    return'POST';
});

Route::put('user/profile',function(){
    return'PUT';
});

Route::delete('user/profile',function(){
    return'DELETE';
});


//-----
//Controller Routes
Route::get('home', [HomeController::class, 'showhome'])->name('home');


//-----
//Redirect Routes
Route::get('about', function(){
    return view('about');
})->name('about');

Route::get('contact', function(){
    return view('contact');
})->name('contact');

//Redirect to named route
Route::get('/', fn() => redirect()->route('home'));


//-----
//Controller Routes
Route::get('employees', [EmployeesController::class, 'index'])->name('employees.index');
Route::get('employees/list', [EmployeesController::class, 'employeelist'])->name('employees.list');
Route::get('employees/create', [EmployeesController::class, 'create'])->name('employees.create');
Route::post('employees/insert', [EmployeesController::class, 'employeeCreate'])->name('employees.insert');

// Auth Routes
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::get('login', [AuthController::class, 'showLogin'])->name('login');

Route::post('register', [AuthController::class, 'register'])->name('register.post');
Route::post('login', [AuthController::class, 'login'])->name('login.post');

// Auth Controller (dashboard, stock, order, report, profile, setting, logout)

Route::prefix('backend')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/stock', [AuthController::class, 'stock'])->name('stock');
    Route::get('/order', [AuthController::class, 'order'])->name('order');
    Route::get('/report', [AuthController::class, 'report'])->name('report');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('/setting', [AuthController::class, 'setting'])->name('setting');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});








