
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Daftar Wahana - Query Builder</h2>
    <p>Halaman ini menggunakan Query Builder Laravel untuk mengelola data wahana.</p>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <a href="{{ route('wahana.query-builder.create') }}"
       class="btn btn-primary mb-3">
        Tambah Wahana
    </a>

    @if ($wahanas->isEmpty())
        <div class="alert alert-info">
            Belum ada data wahana.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama Wahana</th>
                        <th>Deskripsi</th>
                        <th>Lokasi</th>
                        <th>Harga Tiket</th>
                        <th>Jam Operasional</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($wahanas as $wahana)
                        <tr>
                            <td>{{ $wahana->nama_wahana }}</td>
                            <td>{{ $wahana->deskripsi }}</td>
                            <td>{{ $wahana->lokasi }}</td>
                            <td>Rp {{ number_format($wahana->harga_tiket, 0, ',', '.') }}</td>
                            <td>{{ $wahana->jam_operasional }}</td>
                            <td>
                                <a href="{{ route('wahana.query-builder.edit', $wahana->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('wahana.query-builder.destroy', $wahana->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus wahana ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection