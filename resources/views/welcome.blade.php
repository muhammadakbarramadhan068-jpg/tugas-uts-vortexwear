@extends('layouts.app')

@section('title', 'Katalog Custom')

@section('content')
<div class="container">
    <section class="py-5">
        <h1 class="page-title" style="font-size:clamp(2.4rem,6vw,4rem);line-height:1.05;">Baju custom.<br>Dibuat sesuai desainmu.</h1>
        <p class="text-muted mt-3 mb-4" style="max-width:46ch;">Pilih base, tentukan bahan, upload desain sendiri. Produksi real-time, status tiap tahap bisa dilacak.</p>
        <div class="d-flex flex-wrap gap-2">
            @auth
                <a href="{{ route('orders.create') }}" class="btn btn-dark">Mulai Custom</a>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-dark">Pesanan Saya</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-dark">Mulai Custom</a>
                <a href="{{ route('login') }}" class="btn btn-outline-dark">Masuk</a>
            @endauth
        </div>
    </section>

    <section class="py-4 border-top" style="border-color:var(--line)!important;">
        <div class="row g-4 text-center text-md-start">
            <div class="col-md-4"><div class="text-uppercase small text-muted mb-1">Base</div><strong>T-Shirt · Hoodie · Jersey</strong></div>
            <div class="col-md-4"><div class="text-uppercase small text-muted mb-1">Bahan</div><strong>Combed · Fleece · Dry-Fit</strong></div>
            <div class="col-md-4"><div class="text-uppercase small text-muted mb-1">Tracking</div><strong>Pending → Cutting → Sewing → Shipped</strong></div>
        </div>
    </section>

    <section class="py-5">
        <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
            <h2 class="page-title mb-0" style="font-size:clamp(1.6rem,3vw,2.2rem);">Produk</h2>
            @auth
                <a href="{{ route('products.index') }}" class="btn btn-outline-dark btn-sm">Kelola Produk</a>
            @endauth
        </div>

        @if ($products->isEmpty())
            <div class="card-flat empty-state">
                Belum ada produk. Masuk sebagai admin untuk menambah produk.
            </div>
        @else
            <div class="row g-3">
                @foreach ($products as $product)
                    <div class="col-sm-6 col-lg-4">
                        <div class="card-flat h-100">
                            @if ($product->mockup_image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($product->mockup_image) }}" alt="{{ $product->name }}" style="width:100%;height:220px;object-fit:cover;border-bottom:1px solid var(--line);">
                            @endif
                            <div class="p-3">
                                <div class="text-uppercase small text-muted">{{ $product->category?->name ?? 'Tanpa kategori' }}</div>
                                <h3 class="h5 mt-1 mb-2">{{ $product->name }}</h3>
                                <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>Rp {{ number_format($product->base_price, 0, ',', '.') }}</strong>
                                    @auth
                                        <a href="{{ route('orders.create', ['product_id' => $product->id]) }}" class="btn btn-dark btn-sm">Custom</a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm">Login dulu</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection