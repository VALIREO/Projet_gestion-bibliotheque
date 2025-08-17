<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AutheController extends Controller
{
    public function login()
    {
        return view("auth.login")->with("message","Login avec Success");
    }

    public function toLogin(LoginRequest $req)
    {
        $credentials = $req->validated();

        if (Auth::attempt($credentials)) {
            $req->session()->regenerate();

            return redirect()->intended(route('dashboard')); 
        }

        return redirect()
            ->route('login') 
            ->withErrors([
                'email' => 'Email ou mot de passe invalide',
            ])
            ->withInput(['email']);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function register(Request $request){
       
    User::create([
        'name' => $request->name,
        'phone' => $request->phone,
        'email' => $request->email,
        'emailconfirmation' => $request->emailconfirmation,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')->with('success', 'Inscription réussie, vous pouvez vous connecter.');

    }
}


