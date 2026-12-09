<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil pengguna.
     */
    public function edit()
    {
        $user = auth()->user();

        return view('profile.edit', compact('user'));
    }

    /**
     * Mengunggah atau mengganti foto profil.
     */
    public function update(Request $request)
    {
        $request->validate([
            'profile_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'profile_photo.required' => 'Silakan pilih foto profil.',
            'profile_photo.image' => 'File harus berupa gambar.',
            'profile_photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'profile_photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = auth()->user();

        // Simpan foto baru ke storage/app/public/profile-photos.
        $newPhoto = $request->file('profile_photo')
            ->store('profile-photos', 'public');

        if (!$newPhoto) {
            return back()->withErrors([
                'profile_photo' => 'Foto gagal diunggah. Silakan coba lagi.',
            ]);
        }

        // Simpan lokasi foto baru.
        $oldPhoto = $user->profile_photo;

        $user->profile_photo = $newPhoto;
        $user->save();

        // Hapus foto lama setelah foto baru berhasil disimpan.
        if ($oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Menghapus foto profil pengguna.
     */
    public function destroy()
    {
        $user = auth()->user();

        if ($user->profile_photo) {
            Storage::disk('public')->delete($user->profile_photo);

            $user->profile_photo = null;
            $user->save();
        }

        return redirect()->route('profile.edit')
            ->with('success', 'Foto profil berhasil dihapus.');
    }
}
