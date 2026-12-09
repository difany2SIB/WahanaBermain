@extends('layouts.app')

@section('title', 'Detail Wahana')

@section('content')
    <style>
        .detail-container {
            max-width: 900px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
        }

        .detail-data {
            padding: 12px 0;
            border-bottom: 1px solid #ddd;
        }

        .galeri-foto {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 15px;
        }

        .galeri-foto img {
            width: 200px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }

        .tombol-kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>

    <div class="detail-container">
        <h1>Detail Wahana</h1>

        <div class="detail-data">
            <strong>Nama Wahana:</strong>
            {{ $wahana->nama_wahana }}
        </div>

        <div class="detail-data">
            <strong>Deskripsi:</strong>
            {{ $wahana->deskripsi }}
        </div>

        <div class="detail-data">
            <strong>Lokasi:</strong>
            {{ $wahana->lokasi }}
        </div>

        <div class="detail-data">
            <strong>Harga Tiket:</strong>
            Rp {{ number_format($wahana->harga_tiket, 0, ',', '.') }}
        </div>

        <div class="detail-data">
            <strong>Jam Operasional:</strong>
            {{ $wahana->jam_operasional }}
        </div>

        <div class="detail-data">
            <strong>Galeri Foto Wahana</strong>

            <div class="galeri-foto">
                @forelse ($wahana->images as $image)
                    <img
                        src="{{ asset('storage/' . $image->image_path) }}"
                        alt="Foto {{ $wahana->nama_wahana }}"
                    >
                @empty
                    <p>Belum ada foto untuk wahana ini.</p>
                @endforelse
            </div>
        </div>

        <a href="{{ route('wahana.informasi') }}" class="tombol-kembali">
            Kembali ke Informasi Wahana
        </a>
    </div>
@endsection
