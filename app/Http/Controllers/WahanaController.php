<?php

namespace App\Http\Controllers;

use App\Models\wahana;
use App\Models\User;
use App\Mail\WahanaBaruMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;
use App\Services\WahanaImageService;

class WahanaController extends Controller
{
    protected $imageService;

    public function __construct(WahanaImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function index()
    {
        $wahanas = wahana::all();

        return view('wahana.index', compact('wahanas'));
    }

    public function create()
    {
        return view('wahana.create');
    }


public function store(Request $request)
{
    $validated = $request->validate([
        'nama_wahana' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'lokasi' => 'required|string|max:255',
        'harga_tiket' => 'required|numeric|min:0',
        'jam_operasional' => 'required|string|max:255',
        'images' => ['nullable', 'array'],
        'images.*' => [
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ], [
        'images.*.image' => 'File harus berupa gambar.',
        'images.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
        'images.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
    ]);

    // Simpan data wahana
    $wahanaBaru = auth()->user()->wahanas()->create(
        collect($validated)->except('images')->all()
    );

    // Simpan foto wahana jika ada
    try {
        if ($request->hasFile('images')) {
            $this->imageService->storeImages(
                $wahanaBaru,
                $request->file('images')
            );
        }
    } catch (Throwable $e) {
        report($e);

        return back()->withInput()->withErrors([
            'images' => 'Data wahana berhasil dibuat, tetapi foto gagal disimpan. Silakan coba lagi.',
        ]);
    }

    // Ambil semua pengguna Customer
    $customers = User::where('role', 'customer')->get();

    // Kirim email pemberitahuan kepada Customer
    try {
        foreach ($customers as $customer) {
            Mail::to($customer->email)
                ->send(new WahanaBaruMail($wahanaBaru));
        }

        $message = 'Data wahana berhasil ditambahkan dan email pemberitahuan telah dikirim kepada customer!';
    } catch (Throwable $e) {
        report($e);

        $message = 'Data wahana berhasil ditambahkan, tetapi email pemberitahuan gagal dikirim.';
    }

    return redirect()->route('wahana.index')
        ->with('success', $message);
}


    public function show(string $id)
    {
        $wahana = wahana::findOrFail($id);

        return view('wahana.show', compact('wahana'));
    }

    public function edit(string $id)
    {
        $wahana = wahana::findOrFail($id);

        return view('wahana.edit', compact('wahana'));
    }


public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'nama_wahana' => 'required|string|max:255',
        'deskripsi' => 'required|string',
        'lokasi' => 'required|string|max:255',
        'harga_tiket' => 'required|numeric|min:0',
        'jam_operasional' => 'required|string|max:255',
        'images' => ['nullable', 'array'],
        'images.*' => [
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ], [
        'images.*.image' => 'File harus berupa gambar.',
        'images.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
        'images.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
    ]);

    // Pisahkan foto dari data utama
    $imageFiles = $request->file('images', []);
    unset($validated['images']);

    // Cari dan perbarui data wahana
    $wahana = wahana::findOrFail($id);
    $wahana->update($validated);

    // Tambahkan foto baru tanpa menghapus foto lama
    try {
        if (!empty($imageFiles)) {
            $this->imageService->storeImages($wahana, $imageFiles);
        }
    } catch (Throwable $e) {
        report($e);

        return back()->withInput()->withErrors([
            'images' => 'Data wahana berhasil diperbarui, tetapi foto gagal disimpan.',
        ]);
    }

    return redirect()->route('wahana.index')
        ->with('success', 'Data wahana dan foto berhasil diperbarui!');
}


    public function destroy(string $id)
{
    $wahana = wahana::findOrFail($id);

    // Hapus semua file foto dari penyimpanan
    $this->imageService->deleteAllImages($wahana);

    // Hapus data wahana
    $wahana->delete();

    return redirect()->route('wahana.index')
        ->with('success', 'Data wahana berhasil dihapus!');
}
}
