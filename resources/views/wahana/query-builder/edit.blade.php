
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Edit Wahana - Query Builder</h2>
    <p>Perbarui data wahana yang dipilih.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('wahana.query-builder.update', $wahana->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Wahana</label>
            <input type="text" name="nama_wahana"
                   class="form-control"
                   value="{{ old('nama_wahana', $wahana->nama_wahana) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control"
                      rows="3" required>{{ old('deskripsi', $wahana->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi"
                   class="form-control"
                   value="{{ old('lokasi', $wahana->lokasi) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga Tiket</label>
            <input type="number" name="harga_tiket"
                   class="form-control"
                   value="{{ old('harga_tiket', $wahana->harga_tiket) }}"
                   min="0" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jam Operasional</label>
            <input type="text" name="jam_operasional"
                   class="form-control"
                   value="{{ old('jam_operasional', $wahana->jam_operasional) }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>

        <a href="{{ route('wahana.query-builder.index') }}"
           class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
