<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin() {
        return view('school.admin.dashboard');
    }

    public function settings() {
        return view('school.admin.settings.index');
    }
}
