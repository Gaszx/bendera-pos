<!DOCTYPE html>
<html>
<head>
    <title>Struk Internal</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace; /* Font struk */
            font-size: 12px;
            width: 58mm; /* Ukuran Kertas */
            margin: 0;
            padding: 5px;
        }
        .header { text-align: center; margin-bottom: 10px; }
        .bold { font-weight: bold; }
        .line { border-bottom: 1px dashed black; margin: 5px 0; }
        .row { display: flex; justify-content: space-between; margin-bottom: 2px; }
        .footer { text-align: center; margin-top: 15px; font-size: 10px; }
        
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <div class="bold" style="font-size: 14px;">CHECKLIST PACKING</div>
        <div>{{ date('d/m/Y H:i', strtotime($transaction->created_at)) }}</div>
    </div>

    <div class="line"></div>

    <div>
        RESI: <span class="bold">{{ $transaction->transaction_code }}</span><br>
        VIA: {{ $transaction->platform }}<br>
        KE: {{ $transaction->customer_name ?? '-' }}
    </div>

    <div class="line"></div>

    @foreach($transaction->items as $item)
    <div style="margin-bottom: 5px;">
        <div class="bold">{{ $item->product->name }}</div>
        <div class="row">
            <div>{{ $item->qty }} x {{ number_format($item->sell_price) }}</div>
            <div>{{ number_format($item->qty * $item->sell_price) }}</div>
        </div>
    </div>
    @endforeach

    <div class="line"></div>

    <div class="row bold" style="font-size: 14px;">
        <div>TOTAL</div>
        <div>{{ number_format($transaction->total_amount) }}</div>
    </div>

    <div class="footer">
        <div>Admin: {{ $transaction->user->name }}</div>
        <div>-- Internal Use Only --</div>
    </div>

    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <a href="{{ route('transactions.create') }}" style="background: #4f46e5; color: white; padding: 10px; text-decoration: none; border-radius: 5px;">
            Kembali ke Kasir
        </a>
    </div>

</body>
</html>