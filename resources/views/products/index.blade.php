@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row align-items-center mb-4">
        <div class="col-md-4">
            <h3 class="fw-bold mb-0">Stok <span class="text-primary">Gudang</span></h3>
        </div>
        
        <div class="col-md-5">
            <form action="{{ route('products.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control border-primary" 
                           placeholder="Cari nama barang atau barcode..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-primary-custom" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                    @if(request('search') || request('sort'))
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" title="Reset">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="col-md-3 text-end">
            <a href="{{ route('products.create') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-lg me-2"></i>Tambah Barang
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i> <strong>Gagal Hapus:</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card-custom">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>
                            <a href="{{ route('products.index', ['sort' => 'barcode', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="text-decoration-none text-dark">
                                Barcode {!! request('sort') == 'barcode' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                            </a>
                        </th>
                        <th>
                            <a href="{{ route('products.index', ['sort' => 'name', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="text-decoration-none text-dark">
                                Nama Barang {!! request('sort') == 'name' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                            </a>
                        </th>
                        <th>
                            <a href="{{ route('products.index', ['sort' => 'category', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="text-decoration-none text-dark">
                                Kategori {!! request('sort') == 'category' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                            </a>
                        </th>
                        <th>
                            <a href="{{ route('products.index', ['sort' => 'buy_price', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="text-decoration-none text-dark">
                                Modal {!! request('sort') == 'buy_price' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                            </a>
                        </th>
                        <th>
                            <a href="{{ route('products.index', ['sort' => 'sell_price', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="text-decoration-none text-dark">
                                Jual {!! request('sort') == 'sell_price' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                            </a>
                        </th>
                        <th>
                            <a href="{{ route('products.index', ['sort' => 'stock', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}" class="text-decoration-none text-dark">
                                Stok {!! request('sort') == 'stock' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                            </a>
                        </th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                    <tr>
                        <td class="font-monospace text-primary">{{ $p->barcode }}</td>
                        <td class="fw-bold">{{ $p->name }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $p->category->name ?? 'Tanpa Kategori' }}
                            </span>
                        </td>
                        <td class="text-muted small">Rp {{ number_format($p->buy_price) }}</td>
                        <td class="text-success fw-bold">Rp {{ number_format($p->sell_price) }}</td>
                        <td>
                            <span class="badge {{ $p->stock < 10 ? 'bg-danger' : 'bg-success' }}">
                                {{ $p->stock }} Pcs
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('products.edit', $p->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit / Restok">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <a href="{{ route('products.barcode', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-dark me-1" title="Cetak Label">
                                <i class="bi bi-printer"></i>
                            </a>

                            
                            <form action="{{ route('products.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus barang ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger border-0" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam display-1 d-block mb-3"></i>
                            Barang tidak ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection