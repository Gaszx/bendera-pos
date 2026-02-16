@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Edit / Restok Barang</h4>
                    <a href="{{ route('products.index') }}" class="btn btn-light text-muted">Batal</a>
                </div>
                
                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small">Nama Barang</label>
                            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Barcode / SKU</label>
                            <input type="text" name="barcode" class="form-control bg-light" value="{{ $product->barcode }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ $product->category_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Harga Beli</label>
                            <input type="number" name="buy_price" class="form-control" value="{{ $product->buy_price }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Harga Jual</label>
                            <input type="number" name="sell_price" class="form-control" value="{{ $product->sell_price }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold small">Total Stok Sekarang</label>
                            <input type="number" name="stock" class="form-control fw-bold text-primary" value="{{ $product->stock }}" required>
                            <small class="text-muted">Ubah angka ini untuk restok</small>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary-custom w-100 fw-bold">
                            <i class="bi bi-check-circle me-2"></i> SIMPAN PERUBAHAN
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection