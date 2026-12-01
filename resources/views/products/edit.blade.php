@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container" style="max-width:720px;">
    <h1 class="page-title mb-4" style="font-size:2rem;">Edit Produk</h1>

    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="card-flat p-4">
        @csrf @method('PUT')
        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori</label>
            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="base_price" class="form-label">Harga Dasar (Rp)</label>
            <input id="base_price" name="base_price" type="number" min="0" step="1000" class="form-control @error('base_price') is-invalid @enderror" value="{{ old('base_price', $product->base_price) }}" required>
            @error('base_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label for="mockup_image" class="form-label">Ganti Mockup (kosongkan kalau tidak diganti)</label>
            @if ($product->mockup_image)
                <div class="mb-2"><img src="{{ \Illuminate\Support\Facades\Storage::url($product->mockup_image) }}" alt="{{ $product->name }}" class="thumb"></div>
            @endif
            <input id="mockup_image" name="mockup_image" type="file" accept="image/*" class="form-control @error('mockup_image') is-invalid @enderror">
            @error('mockup_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Perbarui</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">Batal</a>
        </div>
    </form>
</div>
@endsection