<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Models\AuthUser;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        $user = \App\Models\AuthUser::where('username', $credentials['username'])->first();
        if (Hash::check($credentials['password'], $user->password)) {
            $request->session()->regenerate();

            Auth::login($user);

            return redirect()->route('admin-home');
        }

        throw ValidationException::withMessages([
            'credentials' => 'Incorrect credentials'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
