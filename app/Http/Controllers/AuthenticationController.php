<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{

    public function login()
    {
        return view('school.login');
    }



    public function loginPost(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        $loginData = $request->except('_token');

        if (Auth::attempt($loginData)) {
            return redirect()->route('dashboard')->with('success', "Welcome Admin Sha.");
        } else {
            return redirect()->route('login')->with('loginError', 'Invalid Gmail or Password...');
        }

        // dd($loginData);
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('login');
    }
}
