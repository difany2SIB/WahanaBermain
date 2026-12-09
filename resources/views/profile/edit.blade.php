@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <h3 class="mb-4">Profil Saya</h3>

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

                    <div class="text-center mb-4">
                        <img
                            src="{{ $user->profile_photo
                                ? asset('storage/' . $user->profile_photo)
                                : asset('assets/img/default-profile.svg') }}"
                            alt="Foto Profil"
                            class="rounded-circle border"
                            width="150"
                            height="150"
                            style="object-fit: cover;"
                        >

                        <h5 class="mt-3">{{ $user->name }}</h5>
                        <p class="text-muted">{{ $user->email }}</p>
                        <span class="badge bg-primary">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>

                    <hr>

                    <h5>Ubah Foto Profil</h5>

                    <form
                        action="{{ route('profile.update') }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <div class="mb-3">
                            <label for="profile_photo" class="form-label">
                                Pilih Foto Baru
                            </label>

                            <input
                                type="file"
                                name="profile_photo"
                                id="profile_photo"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp"
                                required
                            >

                            <small class="text-muted">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Simpan Foto
                        </button>
                    </form>

                    @if ($user->profile_photo)
                        <hr>

                        <form
                            action="{{ route('profile.destroy') }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus foto profil?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-outline-danger">
                                Hapus Foto Profil
                            </button>
                        </form>
                    @endif

                    <div class="mt-4">
                        @if ($user->role === 'admin')
                            <a href="{{ route('dashboard') }}"
                               class="btn btn-secondary">
                                Kembali ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('customer.dashboard') }}"
                               class="btn btn-secondary">
                                Kembali ke Dashboard
                            </a>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
