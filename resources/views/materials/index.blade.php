@extends('layouts.app')

@section('title', 'Bahan Kain')

@section('content')
<div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
        <h1 class="page-title mb-0" style="font-size:2rem;">Bahan Kain</h1>
        <a href="{{ route('materials.create') }}" class="btn btn-dark btn-sm">+ Bahan</a>
    </div>

    <div class="table-responsive card-flat">
        <table class="table table-flat align-middle">
            <thead>
                <tr><th style="width:60px;">#</th><th>Nama Bahan</th><th>Harga Tambahan</th><th style="width:200px;">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($materials as $material)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $material->name }}</strong></td>
                    <td>Rp {{ number_format($material->additional_price, 0, ',', '.') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('materials.edit', $material) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                            <form action="{{ route('materials.destroy', $material) }}" method="POST" onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-dark btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty-state">Belum ada bahan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection