@extends('layouts.app')

@section('content')
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Laporan <span class="text-primary">Keuangan</span></h3>
        
        <form action="{{ route('reports.index') }}" method="GET" class="d-flex gap-2">
            <input type="hidden" name="chart_mode" value="{{ $chartMode }}">
            
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            <span class="align-self-center">-</span>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            
            <button type="submit" class="btn btn-primary-custom">
                <i class="bi bi-filter"></i> Filter
            </button>
            <button type="submit" formaction="{{ route('reports.export') }}" class="btn btn-success text-white">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </button>
        </form>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card-custom bg-white p-3 border-start border-5 border-primary h-100">
                <small class="text-muted fw-bold">TOTAL OMZET (KOTOR)</small>
                <h3 class="fw-bold text-dark mt-1">Rp {{ number_format($totalOmzet) }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom bg-white p-3 border-start border-5 border-danger h-100">
                <small class="text-muted fw-bold">TOTAL MODAL</small>
                <h3 class="fw-bold text-danger mt-1">Rp {{ number_format($totalModal) }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom bg-success text-white p-3 h-100">
                <small class="text-white-50 fw-bold">MARGIN (BERSIH/PROFIT)</small>
                <h3 class="fw-bold mt-1">Rp {{ number_format($totalProfit) }}</h3>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card-custom p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Trend Omzet</h5>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ request()->fullUrlWithQuery(['chart_mode' => 'daily']) }}" 
                           class="btn {{ $chartMode == 'daily' ? 'btn-primary' : 'btn-outline-primary' }}">7 Hari</a>
                        <a href="{{ request()->fullUrlWithQuery(['chart_mode' => 'monthly']) }}" 
                           class="btn {{ $chartMode == 'monthly' ? 'btn-primary' : 'btn-outline-primary' }}">Bulanan</a>
                        <a href="{{ request()->fullUrlWithQuery(['chart_mode' => 'yearly']) }}" 
                           class="btn {{ $chartMode == 'yearly' ? 'btn-primary' : 'btn-outline-primary' }}">Tahunan</a>
                    </div>
                </div>
                <div style="height: 300px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-custom p-3 h-100">
                <h5 class="fw-bold mb-3">Porsi Platform</h5>
                <div style="height: 250px; display: flex; justify-content: center;">
                    <canvas id="platformChart"></canvas>
                </div>
                <div class="text-center mt-3 small text-muted">Distribusi Penjualan</div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card-custom p-4 bg-white shadow-sm">
                <h5 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow text-success me-2"></i>Peringkat Penjualan Produk (Periode Ini)</h5>
                <div style="height: 350px;">
                    <canvas id="topProductsReportChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card-custom p-3">
                <h5 class="fw-bold mb-3">Rincian Transaksi</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="15%">Tanggal</th>
                                <th>Produk & Qty</th> 
                                <th width="12%">Platform</th>
                                <th width="15%">Total Penjualan</th>
                                <th width="12%">Admin</th>
                                <th class="text-end" width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $t)
                            <tr>
                                <td class="small">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @foreach($t->items as $item)
                                        <div class="d-flex justify-content-between border-bottom border-light pb-1 mb-1">
                                            <span class="fw-bold" style="font-size: 0.9rem;">
                                                {{ $item->product->name ?? 'Produk Terhapus' }}
                                            </span>
                                            <span class="badge bg-light text-primary border fw-bold">x{{ $item->qty }}</span>
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    @php
                                        $bg = 'bg-secondary';
                                        if($t->platform == 'Shopee') $bg = 'bg-warning text-dark';
                                        if($t->platform == 'Tokopedia') $bg = 'bg-success';
                                        if($t->platform == 'TikTok') $bg = 'bg-dark';
                                        if($t->platform == 'WhatsApp') $bg = 'bg-info text-dark';
                                    @endphp
                                    <span class="badge {{ $bg }} small">{{ $t->platform }}</span>
                                </td>
                                <td class="fw-bold text-dark">Rp {{ number_format($t->total_amount) }}</td>
                                <td class="small text-muted">{{ $t->user->name }}</td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        <a href="{{ route('transactions.struk', $t->id) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Cetak Ulang">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <form action="{{ route('reports.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan transaksi ini? Stok akan dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Batalkan">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada transaksi.</td></tr>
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
    // 1. Grafik Trend Omzet
    const ctxSales = document.getElementById('salesChart').getContext('2d');
    new Chart(ctxSales, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [{
                label: 'Omzet',
                data: {!! json_encode($chartData['values']) !!},
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + v.toLocaleString() } } }
        }
    });

    // 2. Grafik Porsi Platform
    const ctxPlatform = document.getElementById('platformChart').getContext('2d');
    new Chart(ctxPlatform, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($platformStats->keys()) !!},
            datasets: [{
                data: {!! json_encode($platformStats->values()) !!},
                backgroundColor: ['#FF9900', '#00AA5B', '#000000', '#10358E', '#0dcaf0', '#6c757d'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 10 } } },
            cutout: '70%'
        }
    });

    // 3. GRAFIK PRODUK TERLARIS (HORIZONTAL BAR)
    const ctxTopReport = document.getElementById('topProductsReportChart').getContext('2d');
    new Chart(ctxTopReport, {
        type: 'bar',
        data: {
            labels: {!! json_encode($topProducts->map(fn($p) => $p->product->name ?? 'Produk Terhapus')->toArray()) !!},
            datasets: [{
                label: 'Qty Terjual',
                data: {!! json_encode($topProducts->pluck('total_qty')->toArray()) !!},
                backgroundColor: '#10b981',
                borderRadius: 5,
            }]
        },
        options: {
            indexAxis: 'y', // Horizontal
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true } }
        }
    });
</script>
@endsection