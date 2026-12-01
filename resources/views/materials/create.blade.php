@extends('layouts.app')

@section('title', 'Tambah Bahan')

@section('content')
<div class="container" style="max-width:640px;">
    <h1 class="page-title mb-4" style="font-size:2rem;">Tambah Bahan</h1>

    <form action="{{ route('materials.store') }}" method="POST" class="card-flat p-4">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama Bahan</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label for="additional_price" class="form-label">Harga Tambahan (Rp)</label>
            <input id="additional_price" name="additional_price" type="number" min="0" step="1000" class="form-control @error('additional_price') is-invalid @enderror" value="{{ old('additional_price', 0) }}" required>
            @error('additional_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Simpan</button>
            <a href="{{ route('materials.index') }}" class="btn btn-outline-dark">Batal</a>
        </div>
    </form>
</div>
@endsection