<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\StudentController;
use App\Http\Controllers\Web\InventoryController;
use App\Http\Controllers\Web\CategoryController;

Route::get('/', function () {
    return view('dashboard/index');
});

Route::resource('/posts', PostController::class);
Route::get('/posts', [PostController::class, 'index'])->name('post.index');

Route::resource('/users', UserController::class);
Route::post('/users/save', [UserController::class, 'store'])->name('users.save');

Route::resource('/students', StudentController::class);
Route::get('/students-list', [StudentController::class, 'index'])->name('students.list');

Route::resource('/inventory', InventoryController::class);

Route::resource('/category', CategoryController::class);