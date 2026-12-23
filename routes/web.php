<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('auth')->group(function(){
    Route::get('/', [TaskController::class, 'index']);
    Route::resource('task', TaskController::class);
    Route::post('/restore/{id}', [TaskController::class, 'restore'])->name('restore');
});

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::POST('/login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::POST('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'show']);
Route::post('/register', [RegisterController::class,'register'])->name('register');