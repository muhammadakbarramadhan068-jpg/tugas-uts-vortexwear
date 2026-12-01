@extends('layouts.app')

@section('title', 'Update Status Pesanan')

@section('content')
<div class="container" style="max-width:640px;">
    <h1 class="page-title mb-4" style="font-size:2rem;">Status Pesanan #{{ $order->id }}</h1>

    <div class="card-flat p-4 mb-4">
        <div class="small text-muted text-uppercase mb-1">Detail</div>
        <div><strong>Customer:</strong> {{ $order->user?->name ?? '—' }}</div>
        <div><strong>Produk:</strong> {{ $order->product?->name ?? '—' }}</div>
        <div><strong>Bahan:</strong> {{ $order->material?->name ?? '—' }}</div>
        <div><strong>Ukuran / Qty:</strong> {{ $order->size }} / {{ $order->quantity }}</div>
        <div><strong>Total:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
    </div>

    <form action="{{ route('orders.update', $order) }}" method="POST" class="card-flat p-4">
        @csrf @method('PUT')
        <div class="mb-4">
            <label for="status" class="form-label">Status Produksi</label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                @foreach (['Pending', 'Cutting', 'Sewing', 'Shipped'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $order->status) == $st)>{{ $st }}</option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Simpan Status</button>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-dark">Kembali</a>
        </div>
    </form>
</div>
@endsection