<?php

use App\Http\Controllers\Todo\Todocontroller;
use App\Http\Controllers\User\Userontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/todo', function () {
    return view('todo.app');
});

Route::middleware('auth')->group(function(){
    Route::get('/todo', [Todocontroller::class, 'index']) ->name('todo')->middleware('auth');
Route::post('/todo', [Todocontroller::class, 'store']) ->name('todo.post');
Route::put('/todo/{id}', [Todocontroller::class, 'update']) ->name('todo.update');
Route::delete('/todo/{id}', [Todocontroller::class, 'destroy']) ->name('todo.delete');
Route::get('/user/update-data', [Userontroller::class, 'updatedata'])->name('user.updatedata');
Route::post('/user/update-data', [Userontroller::class, 'doupdatedata'])->name('user.updatedata.post');
});

Route::middleware('guest')->group(function(){
    Route::get('/user/login', [Userontroller::class, 'login']) ->name('login');
Route::post('/user/login', [Userontroller::class, 'dologin']) ->name('login.post');
  Route::get('/user/register', [Userontroller::class, 'register']) ->name('register');
    Route::post('/user/register', [Userontroller::class, 'doregister']) ->name('register.post');
});

Route::get('/user/logout', [Userontroller::class, 'logout']) ->name('logout');