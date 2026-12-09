<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Throwable;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        // Mengirim link reset password ke email pengguna
        try {
            $emailStatus = Password::sendResetLink([
                'email' => $user->email,
            ]);

            if ($emailStatus === Password::RESET_LINK_SENT) {
                $message = 'Registrasi berhasil! Link reset password telah dikirim ke email Anda.';
            } else {
                $message = 'Registrasi berhasil, tetapi link reset password belum dapat dikirim. Silakan coba melalui menu lupa password.';
            }
        } catch (Throwable $e) {
            $message = 'Registrasi berhasil, tetapi pengiriman email gagal. Silakan coba melalui menu lupa password.';
        }

        // Login otomatis setelah registrasi (fitur lama)
        Auth::login($user);

        // Regenerasi session (fitur lama)
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard')
            ->with('success', $message);
    }
}
