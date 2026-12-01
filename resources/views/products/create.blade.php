@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="container" style="max-width:720px;">
    <h1 class="page-title mb-4" style="font-size:2rem;">Tambah Produk</h1>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="card-flat p-4">
        @csrf
        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori</label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="base_price" class="form-label">Harga Dasar (Rp)</label>
            <input id="base_price" name="base_price" type="number" min="0" step="1000" class="form-control @error('base_price') is-invalid @enderror" value="{{ old('base_price', 0) }}" required>
            @error('base_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label for="mockup_image" class="form-label">Gambar Mockup (jpeg/png/webp, maks 10MB)</label>
            <input id="mockup_image" name="mockup_image" type="file" accept="image/*" class="form-control @error('mockup_image') is-invalid @enderror" required>
            @error('mockup_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Simpan</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">Batal</a>
        </div>
    </form>
</div>
@endsection