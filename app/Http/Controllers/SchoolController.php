<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function school() {
        return view('school.school');
    }

    public function login() {
        return view('school.login');
    }

    public function admin() {
        return view('school.admin.dashboard');
    }
}
