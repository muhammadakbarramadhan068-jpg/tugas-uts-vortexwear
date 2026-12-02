@extends('layouts.app')

@section('title', 'Buat Pesanan Custom')

@section('content')
<div class="container" style="max-width:720px;">
    <h1 class="page-title mb-4" style="font-size:2rem;">Buat Pesanan Custom</h1>

    <form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data" class="card-flat p-4">
        @csrf
        <div class="mb-3">
            <label for="product_id" class="form-label">Produk</label>
            <select id="product_id" name="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                <option value="">Pilih produk base</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" @selected(old('product_id', $selectedProductId) == $product->id)>
                        {{ $product->name }} (Base: Rp {{ number_format($product->base_price, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
            @error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="material_id" class="form-label">Bahan Kain</label>
            <select id="material_id" name="material_id" class="form-select @error('material_id') is-invalid @enderror" required>
                <option value="">Pilih bahan kain</option>
                @foreach ($materials as $material)
                    <option value="{{ $material->id }}" @selected(old('material_id') == $material->id)>
                        {{ $material->name }} (+Rp {{ number_format($material->additional_price, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
            @error('material_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="color" class="form-label">Warna Bahan</label>
            <div class="d-flex align-items-center gap-3">
                <input id="color" name="color" type="color" class="form-control form-control-color @error('color') is-invalid @enderror" value="{{ old('color', '#FFFFFF') }}" title="Pilih warna bahan">
                <span class="small text-muted">Warna bebas, sama seperti di 3D Mockup.</span>
            </div>
            @error('color')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6">
                <label for="size" class="form-label">Ukuran</label>
                <select id="size" name="size" class="form-select @error('size') is-invalid @enderror" required>
                    @foreach (['S','M','L','XL','XXL'] as $sz)
                        <option value="{{ $sz }}" @selected(old('size', 'M') == $sz)>{{ $sz }}</option>
                    @endforeach
                </select>
                @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-6">
                <label for="quantity" class="form-label">Jumlah</label>
                <input id="quantity" name="quantity" type="number" min="1" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 1) }}" required>
                @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="custom_design_image" class="form-label">Upload Desain Custom (Opsional)</label>
            <input id="custom_design_image" name="custom_design_image" type="file" accept="image/*" class="form-control @error('custom_design_image') is-invalid @enderror">
            @error('custom_design_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text mb-2">
                Mau lihat dulu hasilnya di baju 3D?
                <a href="{{ url('/mockup/3d.html') }}" target="_blank" class="link-dark fw-semibold">Buka 3D Mockup</a>
            </div>
        </div>

        <div class="mb-4">
            <label for="custom_notes" class="form-label">Catatan Tambahan (Opsional)</label>
            <textarea id="custom_notes" name="custom_notes" rows="3" class="form-control @error('custom_notes') is-invalid @enderror" placeholder="Contoh: posisi sablon di dada kiri, warna tulisan putih.">{{ old('custom_notes') }}</textarea>
            @error('custom_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Kirim Pesanan</button>
            <a href="{{ route('orders.index') }}" class="btn btn-outline-dark">Batal</a>
        </div>
    </form>
</div>
@endsection