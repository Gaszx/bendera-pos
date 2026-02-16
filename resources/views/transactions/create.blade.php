@extends('layouts.app')

@section('content')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-5">
            
            <div id="camera-container" class="card-custom mb-3 d-none">
                <div class="card-body text-center">
                    <h6 class="fw-bold mb-2">Arahkan Kamera ke Barcode Barang</h6>
                    <div id="reader" width="100%"></div>
                    <button onclick="stopCamera()" class="btn btn-danger btn-sm mt-2">Tutup Kamera</button>
                </div>
            </div>

            <div class="card-custom bg-primary text-white border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="bi bi-upc-scan me-2"></i>Input Barang</h5>
                    
                    <div class="mb-3">
                        <label class="small text-white-50">Scan Barcode / Kode Internal</label>
                        <div class="input-group">
                            <span class="input-group-text border-0"><i class="bi bi-barcode"></i></span>
                            <input type="text" id="barcodeInput" class="form-control form-control-lg" placeholder="Scan disini..." autofocus>
                            <button class="btn btn-light" type="button" onclick="startCamera('barcodeInput')">
                                <i class="bi bi-camera-fill"></i>
                            </button>
                        </div>
                    </div>

                    <div class="text-center text-white-50 mb-2 small">- ATAU CARI MANUAL -</div>

                    <div class="mb-2">
                        <div class="input-group">
                            <input type="text" id="manualInput" class="form-control" placeholder="Ketik nama barang...">
                            <button class="btn btn-dark" type="button" onclick="cariManual()"><i class="bi bi-search"></i></button>
                        </div>
                    </div>

                    <div id="searchResultBox" class="list-group mt-2 d-none" style="max-height: 200px; overflow-y: auto; color: black;"></div>
                </div>
            </div>

            <div class="card-custom bg-white border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold text-muted mb-3"><i class="bi bi-info-circle me-2"></i>Informasi Transaksi</h6>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="small fw-bold">Marketplace</label>
                            <select id="platformInput" class="form-select">
                                <option value="Shopee">Shopee</option>
                                <option value="Tokopedia">Tokopedia</option>
                                <option value="TikTok">TikTok</option>
                                <option value="WhatsApp">WhatsApp</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold">Nama Pembeli</label>
                            <input type="text" id="customerInput" class="form-control" placeholder="Nama (Opsional)">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card-custom h-100 border-0 shadow-sm d-flex flex-column bg-white">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Daftar Belanja</h5>
                        <h3 class="fw-bold text-primary mb-0" id="totalDisplay">Rp 0</h3>
                    </div>

                    <div class="table-responsive flex-grow-1 mb-3 bg-light rounded" style="min-height: 400px;">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Nama Barang</th>
                                    <th width="15%">Qty</th>
                                    <th class="text-end" width="25%">Subtotal</th>
                                    <th width="10%"></th>
                                </tr>
                            </thead>
                            <tbody id="cartTable"></tbody>
                        </table>
                        <div id="emptyCartMsg" class="text-center text-muted py-5">
                            <i class="bi bi-cart-x display-4"></i><br>Keranjang Kosong
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-4">
                            <button onclick="prosesTransaksi('save')" class="btn btn-outline-primary w-100 py-3 fw-bold" id="btnSimpan" disabled>
                                <i class="bi bi-save me-2"></i> SIMPAN
                            </button>
                        </div>
                        <div class="col-8">
                            <button onclick="prosesTransaksi('print')" class="btn btn-primary-custom w-100 py-3 fw-bold" id="btnCetak" disabled>
                                <i class="bi bi-printer-fill me-2"></i> SIMPAN & CETAK STRUK
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let cart = [];
    let html5QrcodeScanner = null;
    let targetInputId = null;

    // Fokus otomatis ke scan barang saat halaman terbuka
    $(document).ready(function() {
        $('#barcodeInput').focus();
    });

    // --- LOGIKA SCAN KAMERA ---
    function startCamera(inputId) {
        targetInputId = inputId;
        $('#camera-container').removeClass('d-none');
        if(html5QrcodeScanner === null) {
            html5QrcodeScanner = new Html5Qrcode("reader");
        }
        const config = { fps: 10, qrbox: { width: 250, height: 250 } };
        html5QrcodeScanner.start({ facingMode: "environment" }, config, onScanSuccess)
        .catch(err => alert("Kamera Error: " + err));
    }

    function onScanSuccess(decodedText) {
        $('#' + targetInputId).val(decodedText);
        stopCamera();
        cariBarang(decodedText);
        $('#' + targetInputId).val('');
        playBeep();
    }

    function stopCamera() {
        if(html5QrcodeScanner) {
            html5QrcodeScanner.stop().then(() => {
                $('#camera-container').addClass('d-none');
                html5QrcodeScanner.clear();
            });
        }
    }

    function playBeep() {
        let context = new (window.AudioContext || window.webkitAudioContext)();
        let oscillator = context.createOscillator();
        oscillator.type = "sine"; oscillator.frequency.value = 800;
        oscillator.connect(context.destination); oscillator.start(); 
        setTimeout(() => oscillator.stop(), 100);
    }

    // --- INPUT & SEARCH ---
    $('#barcodeInput').on('keypress', function(e) {
        if(e.which == 13) {
            cariBarang($(this).val());
            $(this).val('');
        }
    });

    $('#manualInput').on('keypress', function(e) {
        if(e.which == 13) cariManual();
    });

    function cariManual() {
        let keyword = $('#manualInput').val();
        if(keyword.length > 1) cariBarang(keyword);
    }

    function cariBarang(keyword) {
        $.ajax({
            url: "{{ route('transactions.search') }}",
            type: "POST",
            data: { _token: "{{ csrf_token() }}", keyword: keyword },
            success: function(res) {
                $('#searchResultBox').addClass('d-none'); 
                if(res.type === 'single') {
                    tambahKeKeranjang(res.data);
                    playBeep();
                    $('#manualInput').val(''); 
                } else if(res.type === 'list') {
                    tampilkanPilihan(res.data);
                }
            },
            error: () => alert('Barang tidak ditemukan!')
        });
    }

    function tampilkanPilihan(products) {
        let html = '';
        products.forEach(p => {
            html += `<button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" onclick='pilihManual(${JSON.stringify(p)})'>
                <div><strong>${p.name}</strong><br><small class="text-muted">${p.barcode}</small></div>
                <span class="badge bg-primary rounded-pill">Rp ${p.sell_price.toLocaleString()}</span>
            </button>`;
        });
        $('#searchResultBox').html(html).removeClass('d-none');
    }

    window.pilihManual = function(produk) {
        tambahKeKeranjang(produk);
        $('#searchResultBox').addClass('d-none');
        $('#manualInput').val('');
        $('#barcodeInput').focus();
    }

    function tambahKeKeranjang(produk) {
        let existing = cart.find(item => item.id === produk.id);
        if(existing) {
            existing.qty += 1;
        } else {
            cart.push({ id: produk.id, name: produk.name, sell_price: parseInt(produk.sell_price), buy_price: parseInt(produk.buy_price), qty: 1 });
        }
        renderTable();
    }

    function renderTable() {
        let html = ''; let total = 0;
        if(cart.length > 0) {
            $('#emptyCartMsg').addClass('d-none');
            $('#btnSimpan, #btnCetak').prop('disabled', false);
        } else {
            $('#emptyCartMsg').removeClass('d-none');
            $('#btnSimpan, #btnCetak').prop('disabled', true);
        }
        cart.forEach((item, index) => {
            let sub = item.sell_price * item.qty; total += sub;
            html += `<tr>
                <td>${item.name}</td>
                <td><input type="number" class="form-control form-control-sm" value="${item.qty}" min="1" onchange="updateQty(${index}, this.value)" style="width: 70px;"></td>
                <td class="text-end">Rp ${sub.toLocaleString()}</td>
                <td class="text-end"><button onclick="hapusItem(${index})" class="btn btn-sm text-danger"><i class="bi bi-trash-fill"></i></button></td>
            </tr>`;
        });
        $('#cartTable').html(html);
        $('#totalDisplay').text('Rp ' + total.toLocaleString());
    }

    function updateQty(index, val) {
        cart[index].qty = parseInt(val);
        renderTable();
    }

    function hapusItem(index) {
        cart.splice(index, 1);
        renderTable();
    }

    // --- PROSES SIMPAN ---
    function prosesTransaksi(actionType) {
        if(cart.length === 0) return;

        $.ajax({
            url: "{{ route('transactions.store') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                platform: $('#platformInput').val(),
                customer_name: $('#customerInput').val(),
                total_amount: parseInt($('#totalDisplay').text().replace(/[^0-9]/g, '')),
                items: cart,
                action: actionType
            },
            success: function(res) {
                if(res.status === 'print') {
                    window.open(res.url, '_blank');
                    location.reload(); 
                } else {
                    alert('Transaksi Berhasil Disimpan!');
                    location.reload();
                }
            },
            error: () => alert('Gagal memproses transaksi!')
        });
    }
</script>
@endsection