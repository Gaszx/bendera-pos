<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    // Ambil Data dari Database
    public function collection()
    {
        return Transaction::with('items')
            ->whereBetween('created_at', [$this->startDate . ' 00:00:00', $this->endDate . ' 23:59:59'])
            ->get();
    }

    // Judul Kolom Excel
    public function headings(): array
    {
        return [
            'Tanggal', 'No Resi', 'Marketplace', 'Customer', 'Total Modal', 'Total Omzet', 'Keuntungan (Profit)'
        ];
    }

    // Isi Baris Excel
    public function map($transaction): array
    {
        // Hitung Modal per Transaksi
        $totalModal = $transaction->items->sum(function($item) {
            return $item->base_price * $item->qty;
        });

        $profit = $transaction->total_amount - $totalModal;

        return [
            $transaction->created_at->format('d-m-Y H:i'),
            $transaction->transaction_code,
            $transaction->platform,
            $transaction->customer_name,
            $totalModal,
            $transaction->total_amount,
            $profit,
        ];
    }
}