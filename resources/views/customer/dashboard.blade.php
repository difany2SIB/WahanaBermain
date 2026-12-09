@extends('layouts.app')

@section('title', 'Dashboard Customer')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2>Dashboard Customer</h2>

            <h4 class="mt-3">
                Selamat datang, {{ Auth::user()->name }}!
            </h4>

            <p class="text-muted">
                Kamu berhasil login sebagai Customer.
            </p>

            <span class="badge bg-primary">
                Role: {{ Auth::user()->role }}
            </span>

            <hr>

            <p>
                Selamat datang di website Wahana Bermain.
                Di sini kamu dapat melihat informasi berbagai
                wahana bermain yang tersedia.
            </p>

            <a href="{{ route('wahana.informasi') }}"
               class="btn btn-primary">
                Lihat Informasi Wahana
            </a>
        </div>
    </div>
</div>
@endsection