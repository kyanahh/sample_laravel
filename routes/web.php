<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ToDoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/register', [AuthController::class, 'register']);

// Route with routing name (Display page)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Post -> submit login form
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::get('/logout', [AuthController::class, 'logout']);

// Route to dashboard
Route::get('/dashboard', [AuthController::class, 'showDashboard'])->name('dashboard');

// Route to users table page
Route::get('/users', [UserController::class, 'userstable'])->name('users');

// Display to do page
Route::get('/todo', [ToDoController::class, 'showTodo'])->name('todo');

// Submit To Do
Route::post('/todo', [ToDoController::class, 'addTodo']);

Route::post('/updateTodo/{id}', [ToDoController::class, 'updateTodo']);

Route::get('/deleteTodo/{id}', [ToDoController::class, 'deleteTodo']);

Route::get('/profile', [ProfileController::class, 'showProfile'])->name('profile');

Route::post('/updateProfile', [ProfileController::class, 'profile']);

