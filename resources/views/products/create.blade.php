@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Input Barang Baru</h4>
                    <a href="{{ route('products.index') }}" class="btn btn-light text-muted">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">Nama Barang</label>
                            <input type="text" name="name" class="form-control" placeholder="Contoh: Bendera Merah Putih 90x60" required autofocus>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Kode Barang (SKU)</label>
                            <div class="input-group">
                                <input type="text" id="barcodeInput" name="barcode" class="form-control fw-bold text-primary" placeholder="Klik tombol generate..." required readonly>
                                <button type="button" onclick="generateKode()" class="btn btn-dark">
                                    <i class="bi bi-magic me-1"></i> Auto
                                </button>
                            </div>
                            <small class="text-muted" style="font-size: 0.75rem">*Klik Auto untuk buat kode unik</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">Harga Beli (Modal)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="buy_price" class="form-control" placeholder="0" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">Harga Jual</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="sell_price" class="form-control" placeholder="0" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">Stok Awal</label>
                            <input type="number" name="stock" class="form-control" value="0" required>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary-custom w-100 fw-bold py-2">
                            <i class="bi bi-save me-2"></i> SIMPAN BARANG
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function generateKode() {
        // Buat kode acak: BRG + 6 angka random
        let random = Math.floor(100000 + Math.random() * 900000);
        let kode = 'BRG-' + random;
        document.getElementById('barcodeInput').value = kode;
    }
    
    // Opsional: Jalankan otomatis saat halaman dibuka
    window.onload = function() {
        generateKode();
    };
</script>
@endsection