<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login.index');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $response = Http::withoutVerifying()->post('https://localhost:7067/api/Auth/login', [
            'email' => $request->email,
            'password' => $request->password
        ]);


        if (! $response->successful()) {
            return back()->with('error', 'Login service error');
        }

        $data = $response->json();

        if (! ($data['success'] ?? false)) {
            return back()->with('error', $data['message'] ?? 'Invalid credentials');
        }

        Session::put('auth_token', $data['token']);
        Session::put('auth_user', $data['user']);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Session::forget(['auth_token', 'auth_user']);
        return redirect()->route('login');
    }
}
