<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()
                ->route('home')
                ->with('feedback.message', 'Sesión iniciada con éxito. ¡Bienvenida a RITUAL!');
}

        return redirect()
            ->back()
            ->withInput()
            ->with('feedback.message', 'Las credenciales no son válidas.');
        
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }
}
