
@extends('templates.auth')

@section('title', 'Register - InventaAlat SMK Wikrama')

@section('illustration-caption', 'Daftarkan akun sekolah Anda untuk mulai meminjam dan mengelola alat praktik dengan mudah.')

@section('content')
    <h1 class="auth-heading">Register</h1>
    <p class="auth-desc">
        Buat akun InventaAlat baru untuk mengakses sistem peminjaman alat SMK Wikrama.
    </p>

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        @if (Session::get('success'))
            <div class="alert alert-success my-3">
                {{ Session::get('success') }}
            </div>
        @endif

        @if (Session::get('failed'))
            <div class="alert alert-danger my-3">
                {{ Session::get('failed') }}
            </div>
        @endif

        {{-- Nama Lengkap --}}
        <div class="mb-3">
            <label for="name" class="field-label">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                class="input-pill form-control @error('name') is-invalid @enderror"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name') }}"
            >

            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- NIS / NIP dan Jurusan --}}
        <div class="row g-3 mb-3">
            <div class="col-12 col-sm-6">
                <label for="nis_nip" class="field-label">NIS / NIP</label>
                <input
                    type="text"
                    id="nis_nip"
                    name="nis_nip"
                    class="input-pill form-control @error('nis_nip') is-invalid @enderror"
                    placeholder="Contoh: 12345678"
                    value="{{ old('nis_nip') }}"
                >

                @error('nis_nip')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-12 col-sm-6">
                <label for="department" class="field-label">
                    Jurusan / Bagian
                    <span class="optional-tag">(Opsional)</span>
                </label>
                <input
                    type="text"
                    id="department"
                    name="department"
                    class="input-pill form-control @error('department') is-invalid @enderror"
                    placeholder="Contoh: PPLG / TJKT"
                    value="{{ old('department') }}"
                >

                @error('department')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="field-label">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="input-pill form-control @error('email') is-invalid @enderror"
                placeholder="contoh@smkwikrama.sch.id"
                value="{{ old('email') }}"
            >

            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Password dan Konfirmasi --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6">
                <label for="password" class="field-label">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="input-pill form-control @error('password') is-invalid @enderror"
                    placeholder="Masukkan password"
                >

                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-12 col-sm-6">
                <label for="password_confirmation" class="field-label">
                    Konfirmasi Password
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="input-pill form-control"
                    placeholder="Ulangi password"
                >
            </div>
        </div>

        <button type="submit" class="btn-auth">
            Daftar
        </button>
    </form>

    <p class="help-text">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login di sini</a>
    </p>
@endsection
