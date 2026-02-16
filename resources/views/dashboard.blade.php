@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-4">Selamat Datang, <span class="text-primary">{{ auth()->user()->name }}</span></h3>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('reports.index') }}" class="text-decoration-none">
                <div class="card-custom bg-primary text-white p-4 h-100 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-white-50 fw-bold">OMZET HARI INI</small>
                            <h2 class="fw-bold mb-0">Rp {{ number_format($omzetHariIni) }}</h2>
                        </div>
                        <i class="bi bi-wallet2 display-4 opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('reports.index') }}" class="text-decoration-none">
                <div class="card-custom bg-white p-4 h-100 shadow-sm border-start border-5 border-success">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold">TRANSAKSI HARI INI</small>
                            <h2 class="fw-bold text-dark mb-0">{{ $transaksiHariIni }} Paket</h2>
                        </div>
                        <i class="bi bi-box-seam text-success display-4 opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('products.index') }}" class="text-decoration-none">
                <div class="card-custom bg-white p-4 h-100 shadow-sm border-start border-5 border-info">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold">TOTAL VARIAN PRODUK</small>
                            <h2 class="fw-bold text-dark mb-0">{{ $totalProduk }} Jenis</h2>
                        </div>
                        <i class="bi bi-tags text-info display-4 opacity-50"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card-custom p-4 shadow-sm bg-white">
                <h5 class="fw-bold mb-4"><i class="bi bi-fire text-danger me-2"></i>5 Produk Terlaris (Bulan Ini)</h5>
                <div style="height: 300px; position: relative;">
                    <canvas id="topProductsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card-custom p-4 shadow-sm bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-danger mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Peringatan Stok Menipis</h5>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-danger">Lihat Semua</a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Barang</th>
                                <th>Barcode</th>
                                <th class="text-center">Sisa Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stokMenipis as $stok)
                            <tr>
                                <td class="fw-bold">{{ $stok->name }}</td>
                                <td class="font-monospace">{{ $stok->barcode }}</td>
                                <td class="text-center">
                                    <span class="badge bg-danger">{{ $stok->stock }} Pcs</span>
                                </td>
                                <td>
                                    <a href="{{ route('products.index', ['search' => $stok->barcode]) }}" class="btn btn-sm btn-light border">Restok</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Semua stok masih aman (di atas 10 pcs).</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctxTop = document.getElementById('topProductsChart').getContext('2d');
        
        // Data dari Controller
        const labels = {!! json_encode($topProducts->map(fn($p) => $p->product->name ?? 'Produk Terhapus')->toArray()) !!};
        const dataValues = {!! json_encode($topProducts->pluck('total_qty')->toArray()) !!};

        new Chart(ctxTop, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: dataValues,
                    backgroundColor: '#4f46e5', // Warna ungu primary
                    hoverBackgroundColor: '#4338ca',
                    borderRadius: 8,
                    barThickness: 30,
                }]
            },
            options: {
                indexAxis: 'y', // Membuat grafik horizontal agar nama barang mudah dibaca
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e1b4b',
                        titleFont: { size: 14 },
                        bodyFont: { size: 13 },
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Terjual: ' + context.raw + ' Pcs';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { display: false },
                        ticks: { stepSize: 1 }
                    },
                    y: {
                        grid: { display: false },
                        ticks: {
                            font: { weight: 'bold', size: 12 }
                        }
                    }
                }
            }
        });
    });
</script>
@endsection