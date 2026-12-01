@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="container" style="max-width:480px;">
    <h1 class="page-title mb-1" style="font-size:2rem;">Masuk</h1>
    <p class="text-muted small mb-4">Login buat lihat pesanan, tracking produksi, dan kelola akun.</p>

    <form method="POST" action="{{ route('login') }}" class="card-flat p-4">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email" autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-2">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label small" for="remember">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-dark w-100">Masuk</button>

        @if (Route::has('password.request'))
            <div class="text-center mt-3">
                <a class="small text-muted" href="{{ route('password.request') }}">Lupa password?</a>
            </div>
        @endif
    </form>

    <p class="small text-muted text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>

    <div class="card-flat p-3 mt-4 small text-muted">
        <div class="text-uppercase small mb-2" style="letter-spacing:.1em;">Akun demo</div>
        <div>Admin: <code>admin@cwear.com</code> / <code>password</code></div>
        <div>Customer: <code>user@cwear.com</code> / <code>password</code></div>
    </div>
</div>
@endsection