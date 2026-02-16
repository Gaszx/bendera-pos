<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cetak Resi</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            width: 100mm; /* Lebar Kertas Resi */
            height: 150mm; /* Tinggi Kertas Resi */
            border: 1px solid #ddd; /* Garis tepi untuk preview */
        }
        .header {
            text-align: center;
            padding: 10px 0;
            border-bottom: 2px solid black;
        }
        .big-code {
            font-size: 24px;
            font-weight: bold;
            margin: 5px 0;
        }
        .content {
            padding: 15px;
        }
        .label-title {
            font-size: 12px;
            color: #555;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .customer-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .details {
            font-size: 14px;
            margin-bottom: 20px;
            border: 1px dashed #333;
            padding: 10px;
        }
        .barcode-area {
            text-align: center;
            margin-top: 20px;
        }
        
        /* Saat di-print, hilangkan margin browser */
        @media print {
            body { border: none; width: auto; height: auto; }
            @page { margin: 0; size: 100mm 150mm; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <div style="font-size: 14px;">BENDERA<span style="font-weight:bold">POS</span> LOGISTICS</div>
        <div class="big-code">{{ $transaction->transaction_code }}</div>
    </div>

    <div class="content">
        <div style="margin-bottom: 20px;">
            <div class="label-title">Penerima:</div>
            <div class="customer-name">{{ $transaction->customer_name ?? 'Customer Umum' }}</div>
            <div>{{ $transaction->platform }} Order</div>
        </div>

        <div class="details">
            <div class="label-title">Isi Paket:</div>
            <ul style="padding-left: 20px; margin: 5px 0;">
                @foreach($transaction->items as $item)
                    <li>
                        <b>{{ $item->qty }}x</b> {{ $item->product->name }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="barcode-area">
            <div style="display: inline-block;">
                {!! $barcode !!}
            </div>
            <div style="letter-spacing: 4px; font-size: 12px; margin-top:5px;">
                {{ $transaction->transaction_code }}
            </div>
        </div>
    </div>

</body>
</html>