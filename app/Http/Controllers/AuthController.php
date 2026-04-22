<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index(){
        return view('auth.login');
    }

    public function login(Request $request){

        if(Auth::attempt($request->only('name','password'))){

            if(Auth::user()->role == 'admin'){
                return redirect('/admin');
            }else{
                return redirect('/dashboard');
            }
        }

        return back()->with('error','Login gagal');
    }

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
}