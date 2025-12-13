<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // ===============================
    //        SHOW LOGIN FORM
    // ===============================
    public function showLoginForm()
    {
        if (Session::has('auth_token')) {
            return redirect()->route('dashboard');
        }

        return view('login.index');
    }

    // ===============================
    //              LOGIN
    // ===============================
    public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $response = Http::withoutVerifying()->post(
            'https://localhost:7067/api/Auth/login',
            [
                'email'    => $request->email,
                'password' => $request->password
            ]
        );

        if (! $response->successful()) {
            return back()->with('error', 'Login service error');
        }

        $data = $response->json();

        if (! ($data['success'] ?? false)) {
            return back()->with('error', $data['message'] ?? 'Invalid credentials');
        }

        Session::put('auth_token', $data['token']);
        Session::put('auth_user', $data['user']);

        Http::withoutVerifying()->post(env('ACTIVITY_SERVICE_URL').'/api/activity/log', [
        'userId' => $data['user']['id'] ?? null,
        'action' => 'LOGIN',
        'description' => 'User login via Laravel'
        ]);


        return redirect()->route('dashboard');
    }

    // ===============================
    //             LOGOUT
    // ===============================
    public function logout()
    {
        Session::forget(['auth_token', 'auth_user']);

        Http::withoutVerifying()->post(env('ACTIVITY_SERVICE_URL').'/api/activity/log', [
        'userId' => Session::get('auth_user.id'),
        'action' => 'LOGOUT',
        'description' => 'User logout via Laravel'
        ]);

        return redirect()->route('login');
    }


    // ===============================
    //        SIMPAN USER BARU
    // ===============================
    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        $response = Http::withoutVerifying()->post(
            'https://localhost:7067/api/Auth/users',
            [
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => $request->password,
            ]
        );

        if (! $response->successful()) {
            return back()->with('error', 'Auth service error');
        }

        $data = $response->json();

        if (! ($data['success'] ?? false)) {
            return back()->with('error', $data['message'] ?? 'Gagal membuat user');
        }

        return back()->with('success', 'User berhasil dibuat');
    }

    public function indexUsers()
{
    $response = Http::withoutVerifying()
        ->get('https://localhost:7067/api/Auth/users');

    if (! $response->successful()) {
        return back()->with('error', 'Gagal mengambil data user');
    }

    $data = $response->json();

    return view('users.index', [
        'users' => $data['users'] ?? []
    ]);
}

}
