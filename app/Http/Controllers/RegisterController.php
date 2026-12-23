<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    public function show(){
        return view('task.register');
    }
   public function register(Request $request){
    $validated = $request->validate([
        'name' => ['required','string','max:255'],
        'email' => ['required', 'email'],
        'password' =>['required'],
    ]);

    $user = User::create($validated);
    return redirect()->route('login')->with('success','account created!');
   }
}