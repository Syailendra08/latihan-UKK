@extends('templates.auth')

@section('title', 'Login - InventaAlat SMK Wikrama')

@section('illustration-caption', 'Kelola stok, peminjaman, dan pengembalian alat praktik sekolah dengan lebih rapi dan
    cepat.')

@section('content')
    <h1 class="auth-heading">Login</h1>
    <p class="auth-desc">
        Halo! Selamat datang di InventaAlat, sistem pengelolaan dan peminjaman alat SMK Wikrama.
    </p>

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        @if (Session::get('success'))
            <div class="alert alert-success my-3">{{ Session::get('success') }}</div>
        @endif

        @if (Session::get('failed'))
            <div class="alert alert-danger my-3">{{ Session::get('failed') }}</div>
        @endif



        <div class="mb-3">
            <label for="identity" class="field-label">Email / NIS/NIP</label>
            <input type="text" id="identity" name="identity" class="input-pill form-control @error('identity') is-invalid @enderror" value="{{ old('identity') }}" placeholder="Alamat Email / NIS / NIP">
            <div class="field-hint">Bisa menggunakan email atau NIS/NIP</div>
        </div>

        @error('identity')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        <div class="mb-2">
            <label for="password" class="field-label">Password</label>
            <input type="password" id="password" name="password" class="input-pill form-control @error('password') is-invalid @enderror " placeholder="Password akun" value="{{ old('password') }}">
            <div class="field-hint">Password akun</div>
        </div>

        @error('password')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        <div class="remember-row">
            <div class="form-check d-flex align-items-center gap-2 mb-0 ps-0">
                <input type="checkbox" id="remember" name="remember" class="form-check-input ms-0">
                <label for="remember" class="form-check-label">Ingat saya</label>
            </div>
            <span class="optional-tag">Opsional</span>
        </div>

        <button type="submit" class="btn-auth">
            Login
        </button>
    </form>

    <p class="help-text">
        Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
    </p>
    <p class="help-text mt-2">
        Kendala ketika login? <a href="#">Hubungi Admin</a>
    </p>
@endsection
