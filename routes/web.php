<?php

use App\Http\Controllers\AuthenticateController;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('school', [SchoolController::class, 'school']);

Route::get('school/login', [SchoolController::class, 'login'])->name('login');
Route::post('loginPost', [AuthenticateController::class, 'loginPost'])->name('admin.login');

Route::group(['middleware'=> 'auth'], function(){

    Route::get('school/admin', [SchoolController::class, 'admin'])->name('dashboard');
    Route::resource('admin/students', StudentController::class);
    Route::resource('admin/teachers', TeacherController::class);
    Route::resource('admin/pages', PageController::class);
    Route::resource('admin/blocks', BlockController::class);
    Route::resource('admin/sliders', SliderController::class);

    Route::get('logout', [AuthenticateController::class, 'logout'])->name('admin.logout');

});
