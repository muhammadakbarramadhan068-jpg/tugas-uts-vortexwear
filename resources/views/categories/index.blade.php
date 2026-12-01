@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<div class="container">
    <div class="d-flex align-items-end justify-content-between flex-wrap gap-2 mb-4">
        <h1 class="page-title mb-0" style="font-size:2rem;">Kategori</h1>
        <a href="{{ route('categories.create') }}" class="btn btn-dark btn-sm">+ Kategori</a>
    </div>

    <div class="table-responsive card-flat">
        <table class="table table-flat align-middle">
            <thead>
                <tr><th style="width:60px;">#</th><th>Nama</th><th>Deskripsi</th><th style="width:200px;">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td class="text-muted small">{{ \Illuminate\Support\Str::limit($category->description, 80) ?: '—' }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-dark btn-sm">Edit</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Produk terkait ikut terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-dark btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty-state">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection