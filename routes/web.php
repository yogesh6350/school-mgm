<?php

use App\Http\Controllers\BlockController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('school', [SchoolController::class, 'school']);

Route::get('school/login', [SchoolController::class, 'login']);

Route::get('school/admin', [SchoolController::class, 'admin']);

Route::resource('admin/students', StudentController::class);

Route::resource('admin/teachers', TeacherController::class);

Route::resource('admin/pages', PageController::class);

Route::resource('admin/blocks', BlockController::class);

Route::resource('admin/sliders', SliderController::class);

Route::resource('admin/users', UserController::class);