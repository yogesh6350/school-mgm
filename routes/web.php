<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [SchoolController::class, 'school'])->name('school');
Route::get('/page/{slug}', [SchoolController::class, 'pageView'])->name('page');
Route::get('/contact', [SchoolController::class, 'contact'])->name('contact');


Route::get('/login', [AuthenticationController::class, 'login'])->name('login');
Route::post('loginPost', [AuthenticationController::class, 'loginPost'])->name('admin.login');

Route::group(['middleware' => 'auth'], function () {
    
    Route::get('/admin', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('admin/students', StudentController::class);
    Route::resource('admin/teachers', TeacherController::class);
    Route::resource('admin/pages', PageController::class);
    Route::resource('admin/blocks', BlockController::class);
    Route::resource('admin/sliders', SliderController::class);
    Route::resource('admin/users', UserController::class);

    Route::get('admin/settings', [DashboardController::class, 'settings'])->name('admin.settings');

    // logout route
    Route::get('logout', [AuthenticationController::class, 'logout'])->name('admin.logout');
});
