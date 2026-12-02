<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticateController extends Controller
{
    public function loginPost(Request $request) {

        // validate 

        $loginData = $request->except('_token');

        if(Auth::attempt($loginData)) {
            return redirect()->route('dashboard');
        } else {
            return redirect()->route('login');
        }
    }

    public function logout() {
        Auth::logout();
        
        return redirect()->route('login');
    }
}
