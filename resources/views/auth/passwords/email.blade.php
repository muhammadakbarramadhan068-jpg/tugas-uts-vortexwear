@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
<div class="container" style="max-width:480px;">
    <h1 class="page-title mb-1" style="font-size:2rem;">Lupa Password</h1>
    <p class="text-muted small mb-4">Masukkan email akun, kami kirim link reset password.</p>

    @if (session('status'))
        <div class="alert alert-dark border-0 rounded-0 small" role="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="card-flat p-4">
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autocomplete="email" autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-dark w-100">Kirim Link Reset</button>
    </form>
</div>
@endsection