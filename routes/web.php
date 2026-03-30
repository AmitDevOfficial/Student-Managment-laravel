<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

// Admin
Route::get('/', [AdminController::class, 'index']);
Route::post('/register-student', [AdminController::class, 'create_student']);
// Student
Route::get('/login', [StudentController::class, 'login']);
Route::post('/login', [StudentController::class, 'login_stu']);


Route::middleware('admin')->group(function(){
    Route::get('/view-student', [AdminController::class, 'view_student']);
    Route::get('/edit-student/{id}', [AdminController::class, 'edit_student']);
    Route::post('/update-student/{id}', [AdminController::class, 'update_student']);
    Route::get('/delete-student/{id}', [AdminController::class, 'dlt_student']);
});


Route::middleware('student')->group(function(){
    Route::get('/student-profile', [StudentController::class, 'student_profile']);
    Route::post('/logout', [StudentController::class, 'logout']);
    Route::get('/delete-profile/{id}', [StudentController::class, 'dlt_profile']);
    // Add Book
    Route::get('/add-book', [BookController::class, 'add_book']);
    Route::post('/add-book', [BookController::class, 'create_book']);
    Route::get('/delete-book/{id}', [BookController::class, 'dlt_book']);
});
