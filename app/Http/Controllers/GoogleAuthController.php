<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            // Mengambil data akun Google
            $googleUser = Socialite::driver('google')->user();

            Log::info('GOOGLE: Data akun berhasil diambil');

            // Mencari akun berdasarkan email
            $user = User::where('email', $googleUser->email)->first();

            // Membuat akun customer jika belum terdaftar
            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'password' => Str::random(32),
                ]);
            }

            Log::info('GOOGLE: User ditemukan', [
                'id' => $user->id,
                'role' => $user->role,
            ]);

            // Google Login hanya untuk customer
            if ($user->role !== 'customer') {
                return redirect()->route('admin.login')
                    ->with('error', 'Login Google hanya tersedia untuk customer.');
            }

            // Login customer
            Auth::login($user);

            // Regenerasi session sekali saja
            request()->session()->regenerate();

            Log::info('GOOGLE: Login dan session berhasil');

            // Masuk ke Dashboard Customer
            return redirect()->route('customer.dashboard')
                ->with('success', 'Login dengan Google berhasil!');

        } catch (\Throwable $e) {
            Log::error('GOOGLE LOGIN ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()->route('admin.login')
                ->with('error', 'Login Google gagal. Silakan coba kembali.');
        }
    }
}