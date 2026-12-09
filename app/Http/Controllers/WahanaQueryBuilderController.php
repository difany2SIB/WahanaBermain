<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WahanaQueryBuilderController extends Controller
{
    public function index()
    {
        $wahanas = DB::table('wahanas')->get();

        return view('wahana.query-builder.index', compact('wahanas'));
    }

    public function create()
    {
        return view('wahana.query-builder.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_wahana' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'harga_tiket' => 'required|numeric|min:0',
            'jam_operasional' => 'required|string|max:255',
        ]);

        DB::table('wahanas')->insert([
            'nama_wahana' => $validated['nama_wahana'],
            'deskripsi' => $validated['deskripsi'],
            'lokasi' => $validated['lokasi'],
            'harga_tiket' => $validated['harga_tiket'],
            'jam_operasional' => $validated['jam_operasional'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('wahana.query-builder.index')
            ->with('success', 'Data wahana berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $wahana = DB::table('wahanas')->where('id', $id)->first();

        abort_if(!$wahana, 404);

        return view('wahana.query-builder.edit', compact('wahana'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_wahana' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:255',
            'harga_tiket' => 'required|numeric|min:0',
            'jam_operasional' => 'required|string|max:255',
        ]);

        $wahana = DB::table('wahanas')->where('id', $id)->first();

        abort_if(!$wahana, 404);

        DB::table('wahanas')->where('id', $id)->update([
            'nama_wahana' => $validated['nama_wahana'],
            'deskripsi' => $validated['deskripsi'],
            'lokasi' => $validated['lokasi'],
            'harga_tiket' => $validated['harga_tiket'],
            'jam_operasional' => $validated['jam_operasional'],
            'updated_at' => now(),
        ]);

        return redirect()->route('wahana.query-builder.index')
            ->with('success', 'Data wahana berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $wahana = DB::table('wahanas')->where('id', $id)->first();

        abort_if(!$wahana, 404);

        DB::table('wahanas')->where('id', $id)->delete();

        return redirect()->route('wahana.query-builder.index')
            ->with('success', 'Data wahana berhasil dihapus!');
    }
}
