@extends('layouts.app')

@section('title', 'Pesanan')

@section('content')
<div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <h1 class="page-title mb-0" style="font-size:2rem;">Pesanan</h1>
            <p class="text-muted small mb-0 mt-1">@if(Auth::user()->role === 'admin') Semua pesanan customer. @else Pesanan milik akunmu. @endif</p>
        </div>
        <a href="{{ route('orders.create') }}" class="btn btn-dark btn-sm">+ Pesanan</a>
    </div>

    <div class="table-responsive card-flat">
        <table class="table table-flat align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    @if (Auth::user()->role === 'admin')<th>Customer</th>@endif
                    <th>Produk</th><th>Bahan</th><th>Ukuran</th><th>Qty</th><th>Total</th><th>Status</th><th>Desain</th><th>Catatan</th><th style="width:170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    @if (Auth::user()->role === 'admin')<td class="small">{{ $order->user?->name ?? '—' }}</td>@endif
                    <td><strong>{{ $order->product?->name ?? '—' }}</strong></td>
                    <td class="small">{{ $order->material?->name ?? '—' }}</td>
                    <td>
                        {{ $order->size }}
                        <span class="d-inline-block rounded-circle border ms-1 align-middle" style="width:14px;height:14px;background:{{ $order->color ?? '#FFFFFF' }};" title="Warna bahan {{ $order->color ?? '#FFFFFF' }}"></span>
                    </td>
                    <td>{{ $order->quantity }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td><span class="badge-status">{{ $order->status }}</span></td>
                    <td>
                        @if ($order->custom_design_image)
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($order->custom_design_image) }}" target="_blank" rel="noopener">Lihat</a>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td class="small" style="max-width:200px;">{{ $order->custom_notes ?: '—' }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            @if (Auth::user()->role === 'admin')
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline-dark btn-sm">Status</a>
                            @endif
                            <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-dark btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ Auth::user()->role === 'admin' ? 11 : 10 }}" class="empty-state">Belum ada pesanan. <a href="{{ route('orders.create') }}">Buat pesanan pertama</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection