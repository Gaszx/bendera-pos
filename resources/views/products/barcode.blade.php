<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cetak Label</title>
    <style>
        /* CSS KHUSUS PRINT - Disatukan disini agar load cepat */
        body { 
            font-family: sans-serif; 
            margin: 0; 
            padding: 20px;
            display: flex;
            justify-content: center; /* Posisi tengah layar */
        }
        .label-container {
            border: 2px dashed #000; /* Garis potong */
            padding: 10px;
            /* LEBAR DITAMBAH AGAR BARCODE MUAT */
            width: 260px; 
            height: 150px; /* Tinggi fix biar seragam */
            border-radius: 8px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .product-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            width: 100%;
            white-space: nowrap; 
            overflow: hidden;
            text-overflow: ellipsis; /* Nama panjang jadi ... */
        }
        .barcode-box {
            margin: 5px 0;
            background: white;
            padding: 5px;
        }
        /* Trik agar Barcode menyesuaikan lebar kotak */
        .barcode-box > div {
            transform: scale(0.9); /* Kecilkan sedikit biar aman */
        }
        .sku {
            font-size: 10px;
            letter-spacing: 3px;
            margin-top: 2px;
        }
        .price-tag {
            font-size: 18px;
            font-weight: 900;
            margin-top: 5px;
            border-top: 1px solid #000;
            width: 80%;
            padding-top: 2px;
        }
    </style>
</head>
<body onload="window.print()"> 

    <div class="label-container">
        <div class="product-name">{{ $product->name }}</div>
        
        <div class="barcode-box">
            {!! $barcode !!}
        </div>
        
        <div class="sku">{{ $product->barcode }}</div>
        <div class="price-tag">Rp {{ number_format($product->sell_price) }}</div>
    </div>

</body>
</html>