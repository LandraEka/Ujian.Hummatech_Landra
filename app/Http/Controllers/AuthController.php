<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUser();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login_id' => 'required|string',
            'password' => 'required|string',
        ], [
            'login_id.required' => 'Email atau NIP/NISN wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginId = $credentials['login_id'];
        $password = $credentials['password'];

        // Determine if logging in via email or identifier number (NISN/NIP)
        $field = filter_var($loginId, FILTER_VALIDATE_EMAIL) ? 'email' : 'identifier_number';

        if (Auth::attempt([$field => $loginId, 'password' => $password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectUser()->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'login_id' => 'Kredensial yang Anda masukkan tidak cocok dengan data kami.',
        ])->onlyInput('login_id');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    protected function redirectUser()
    {
        $user = Auth::user();
        if ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        } elseif ($user->isTeacher() || $user->isAdmin()) {
            return redirect()->route('teacher.dashboard');
        }
        return redirect('/');
    }
}
