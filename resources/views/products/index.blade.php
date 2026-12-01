@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
        <h1 class="page-title mb-0" style="font-size:2rem;">Produk</h1>
        <a href="{{ route('products.create') }}" class="btn btn-dark btn-sm">+ Produk</a>
    </div>

    <div class="table-responsive card-flat">
        <table class="table table-flat align-middle">
            <thead>
                <tr><th style="width:90px;">Mockup</th><th>Nama</th><th>Kategori</th><th>Harga Dasar</th><th style="width:200px;">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>
                        @if ($product->mockup_image)
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($product->mockup_image) }}" alt="{{ $product->name }}" class="thumb">
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td><strong>{{ $product->name }}</strong><div class="text-muted small">{{ \Illuminate\Support\Str::limit($product->description, 60) }}</div></td>
                    <td class="small">{{ $product->category?->name ?? '—' }}</td>
                    <td>Rp {{ number_format($product->base_price, 0, ',', '.') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-dark btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty-state">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection