<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;    

class LoginController extends Controller
{
    public function show(){
        return view('task.login');
    }

    public function authenticate(Request $request){
        $credentials = $request->validate([
         'email' => ['required', 'email'],
         'password' => ['required'],
        ]);
        if(Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended('/');
        }
        return back()->withErrors([
            'email' => 'The provided credentials does not exist',  
        ])->onlyInput('email');
    }

    public function logout(Request $request){
       $request->session()->invalidate();
       $request->session()->regenerateToken();
       return redirect('/login');
    }
}
