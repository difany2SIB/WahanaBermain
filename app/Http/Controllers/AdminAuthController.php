<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('dashboard')
                    ->with('success', 'Berhasil login sebagai Admin.');
            }

            if (Auth::user()->role === 'customer') {
                return redirect()->route('customer.dashboard')
                    ->with('success', 'Berhasil login sebagai Customer.');
            }

            Auth::logout();

            return redirect()->route('admin.login')
                ->withErrors([
                    'email' => 'Role akun tidak dikenali.',
                ]);
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Berhasil logout.');
    }
}