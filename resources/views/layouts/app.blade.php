<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VortexWear') — VortexWear</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{
            --ink:#111111; --paper:#FFFFFF; --ash:#F4F4F4; --smoke:#8A8A8A; --line:#E5E5E5;
            --bs-body-font-family:'DM Sans',system-ui,sans-serif;
            --bs-body-color:#111111; --bs-body-bg:#FFFFFF;
            --bs-primary:#111111; --bs-border-color:#E5E5E5; --bs-link-color:#111111; --bs-link-hover-color:#555555;
        }
        a{color:var(--ink)}
        a:hover{color:#555555}
        body{font-family:'DM Sans',system-ui,sans-serif;background:var(--paper);color:var(--ink)}
        .btn{--bs-btn-border-radius:999px;--bs-btn-font-weight:700;--bs-btn-padding-y:.6rem;--bs-btn-padding-x:1.4rem}
        .btn-dark{--bs-btn-bg:#111111;--bs-btn-border-color:#111111;--bs-btn-hover-bg:#FFFFFF;--bs-btn-hover-border-color:#111111;--bs-btn-hover-color:#111111}
        .btn-outline-dark{--bs-btn-color:#111111;--bs-btn-border-color:#111111;--bs-btn-hover-bg:#111111;--bs-btn-hover-border-color:#111111}
        .navbar-vortex{border-bottom:1px solid var(--line);background:rgba(255,255,255,.92);backdrop-filter:blur(8px)}
        .navbar-vortex .navbar-brand{font-weight:700;letter-spacing:.08em;text-transform:uppercase}
        .navbar-vortex .nav-link{font-weight:500;font-size:.95rem;color:var(--ink)}
        .navbar-vortex .nav-link:hover{color:var(--smoke)}
        .page-title{text-transform:uppercase;letter-spacing:-.01em;font-weight:700}
        .card-flat{border:1px solid var(--line);border-radius:0;background:var(--paper)}
        .table-flat{border:1px solid var(--line);margin-bottom:0}
        .table-flat th{font-size:.75rem;text-transform:uppercase;letter-spacing:.1em;color:var(--smoke);font-weight:600;background:var(--ash);border-color:var(--line)}
        .table-flat td{vertical-align:middle;border-color:var(--line)}
        .form-control,.form-select{border-radius:8px;border-color:var(--line);padding:.7rem .9rem}
        .form-control:focus,.form-select:focus{border-color:var(--ink);box-shadow:0 0 0 2px rgba(17,17,17,.15)}
        .form-label{font-size:.78rem;text-transform:uppercase;letter-spacing:.1em;color:var(--smoke);font-weight:600}
        .badge-status{font-size:.72rem;letter-spacing:.08em;text-transform:uppercase;border-radius:999px;padding:.35em .8em;border:1px solid var(--line);background:var(--ash);color:var(--ink)}
        .thumb{width:64px;height:64px;object-fit:cover;border:1px solid var(--line)}
        .empty-state{padding:3rem 1rem;text-align:center;color:var(--smoke)}
        footer.site{border-top:1px solid var(--line);color:var(--smoke);font-size:.85rem;padding:2rem 0;margin-top:4rem}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-vortex sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">VortexWear</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Katalog</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('/mockup/3d.html') }}" target="_blank">3D Mockup</a></li>
                @auth
                    @if (Auth::user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Kategori</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('materials.index') }}">Bahan</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Pesanan</a></li>
                @endauth
            </ul>
            <ul class="navbar-nav ms-auto align-items-md-center gap-2">
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    @endif
                    @if (Route::has('register'))
                        <li class="nav-item"><a class="btn btn-dark btn-sm" href="{{ route('register') }}">Daftar</a></li>
                    @endif
                @else
                    <li class="nav-item"><span class="nav-link text-muted">{{ Auth::user()->name }}@if(Auth::user()->role === 'admin') · admin @endif</span></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-dark btn-sm">Keluar</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    @if (session('success') || $errors->any())
    <div class="container">
        @if (session('success'))
            <div class="alert alert-dark border-0 rounded-0 mb-4" role="alert">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-0 mb-4" role="alert">
                <strong>Ada yang salah:</strong>
                <ul class="mb-0 mt-2">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
    </div>
    @endif
    @yield('content')
</main>

<footer class="site">
    <div class="container">© {{ date('Y') }} VortexWear. Custom apparel, dibuat sesuai desainmu.</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>