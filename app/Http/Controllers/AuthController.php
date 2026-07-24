<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->input('username'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return Redirect::back()->withErrors(['login' => 'Username atau password salah'])->withInput();
        }

        Session::put('username', $user->username);
        Session::put('role', $user->role);

        return Redirect::route($user->role === 'admin' ? 'admin.dashboard' : 'home');
    }

    public function logout()
    {
        Session::forget(['username', 'role']);
        return Redirect::route('home');
    }
}
