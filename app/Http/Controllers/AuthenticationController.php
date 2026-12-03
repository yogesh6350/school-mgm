<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticationController extends Controller
{
    public function loginPost(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:8',
        ]);

        $loginData = $request->except('_token');

        if(Auth::attempt($loginData)){
            return redirect()->route('dashboard');
        }else{
            return redirect()->route('login');
        }

        // dd($loginData);
    }

    public function logout() {
        Auth::logout();

        return redirect()->route('login');
    }
}
