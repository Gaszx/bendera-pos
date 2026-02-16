<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem POS</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>

    <nav class="sidebar d-flex flex-column">
        <div class="brand-logo">Graha<span style="color:black">Jaya</span></div>
        
        <ul class="nav flex-column mt-4">
            <li class="nav-item mb-2">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('transactions.create') }}" class="nav-link {{ request()->is('kasir*') ? 'active' : '' }}">
                    <i class="bi bi-cart4 me-2"></i> Kasir / Packing
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->is('products*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam me-2"></i> Produk
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('categories.index') }}" class="nav-link {{ request()->is('categories*') ? 'active' : '' }}">
                    <i class="bi bi-tags me-2"></i> Kategori
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i> Laporan
                </a>
            </li>
            <li class="nav-item mt-auto">
                <a href="#" class="nav-link text-danger">
                    <i class="bi bi-box-arrow-left me-2"></i> Keluar
                </a>
            </li>
        </ul>
    </nav>

    <main class="main-content">
        <button class="btn btn-primary-custom d-md-none mb-3" onclick="toggleSidebar()">
            <i class="bi bi-list"></i> Menu
        </button>

        @yield('content')
    </main>

    <footer class="py-4 mt-auto">
        <div class="container-fluid">
            <div style="margin-left: 260px;" class="text-center">
                <p class="text-muted small mb-0">
                    &copy; {{ date('Y') }} <strong>Graha Jaya</strong>. 
                    Dibuat dengan sepenuh hatii❤️ 
                </p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>
</body>
</html>