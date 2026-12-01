@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container" style="max-width:640px;">
    <h1 class="page-title mb-4" style="font-size:2rem;">Edit Kategori</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST" class="card-flat p-4">
        @csrf @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label for="description" class="form-label">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Perbarui</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-dark">Batal</a>
        </div>
    </form>
</div>
@endsection