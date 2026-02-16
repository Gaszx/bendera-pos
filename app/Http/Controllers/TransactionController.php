<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Picqer\Barcode\BarcodeGeneratorHTML;
use Carbon\Carbon; 
use App\Exports\TransactionExport;
use Maatwebsite\Excel\Facades\Excel;

class TransactionController extends Controller
{
    public function create()
    {
        return view('transactions.create');
    }

    // Pencarian Barang (Barcode atau Nama)
    public function searchProduct(Request $request)
    {
        $keyword = $request->keyword;

        $products = Product::where('barcode', $keyword)
                            ->orWhere('name', 'LIKE', "%{$keyword}%")
                            ->get();
        
        if ($products->count() == 1) {
            return response()->json([
                'status' => 'success',
                'data' => $products->first(),
                'type' => 'single'
            ]);
        } elseif ($products->count() > 1) {
            return response()->json([
                'status' => 'success',
                'data' => $products,
                'type' => 'list'
            ]);
        }
        
        return response()->json(['status' => 'not_found'], 404);
    }

    // SIMPAN TRANSAKSI (Dengan Generate Kode Otomatis)
    public function store(Request $request)
    {
        // Validasi: transaction_code tidak lagi dikirim dari input user
        $request->validate([
            'items' => 'required|array',
            'platform' => 'required',
            'action' => 'required',
        ]);

        // Gunakan DB Transaction agar jika satu gagal, semua dibatalkan
        $transactionId = DB::transaction(function () use ($request) {
            
            // 1. GENERATE KODE TRANSAKSI OTOMATIS
            // Format: TRX-20260213-XXXX (TahunBulanHari-Random4Digit)
            $autoCode = 'TRX-' . date('Ymd') . '-' . strtoupper(substr(md5(microtime()), 0, 4));

            // 2. Simpan Data Kepala Transaksi
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'transaction_code' => $autoCode, 
                'platform' => $request->platform,
                'customer_name' => $request->customer_name ?? 'Pelanggan Umum',
                'total_amount' => $request->total_amount,
            ]);

            // 3. Simpan Detail Item & Kurangi Stok
            foreach ($request->items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'qty' => $item['qty'],
                    'base_price' => $item['buy_price'],
                    'sell_price' => $item['sell_price'],
                ]);

                // Update Stok Produk
                $product = Product::find($item['id']);
                $product->decrement('stock', $item['qty']);
            }

            return $transaction->id;
        });

        // Respons untuk Frontend (AJAX)
        if ($request->action == 'print') {
            return response()->json([
                'status' => 'print',
                'url' => route('transactions.struk', $transactionId)
            ]);
        } else {
            return response()->json([
                'status' => 'save'
            ]);
        }
    }

    public function printStruk($id)
    {
        $transaction = Transaction::with('items.product')->findOrFail($id);
        return view('transactions.struk', compact('transaction'));
    }

    public function printLabel($id)
    {
        $transaction = Transaction::with('items.product')->findOrFail($id);
        $generator = new BarcodeGeneratorHTML();
        // Label sekarang menggunakan Kode TRX otomatis
        $barcode = $generator->getBarcode($transaction->transaction_code, $generator::TYPE_CODE_128);
        return view('transactions.label', compact('transaction', 'barcode'));
    }

    // --- MODUL LAPORAN ---

    public function index(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        $chartMode = $request->chart_mode ?? 'daily';

        $transactions = Transaction::with(['items.product', 'user'])
                        ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                        ->latest()
                        ->get();

        $totalOmzet = $transactions->sum('total_amount');
        $totalModal = 0;
        foreach($transactions as $t) {
            foreach($t->items as $item) $totalModal += ($item->base_price * $item->qty);
        }
        $totalProfit = $totalOmzet - $totalModal;

        // Logika Grafik
        $chartData = ['labels' => [], 'values' => []];
        if ($chartMode == 'daily') {
            for($i=6; $i>=0; $i--) {
                $date = Carbon::now()->subDays($i);
                $chartData['labels'][] = $date->format('d M');
                $chartData['values'][] = Transaction::whereDate('created_at', $date->format('Y-m-d'))->sum('total_amount');
            }
        } elseif ($chartMode == 'monthly') {
            for($i=1; $i<=12; $i++) {
                $chartData['labels'][] = Carbon::create()->month($i)->format('M');
                $chartData['values'][] = Transaction::whereYear('created_at', date('Y'))->whereMonth('created_at', $i)->sum('total_amount');
            }
        } elseif ($chartMode == 'yearly') {
            for($i=4; $i>=0; $i--) {
                $year = Carbon::now()->subYears($i)->format('Y');
                $chartData['labels'][] = $year;
                $chartData['values'][] = Transaction::whereYear('created_at', $year)->sum('total_amount');
            }
        }

        $platformStats = Transaction::select('platform', DB::raw('sum(total_amount) as total'))
                         ->groupBy('platform')
                         ->pluck('total', 'platform');
                         
        $topProducts = TransactionItem::whereHas('transaction', function($q) use ($startDate, $endDate) {
            $q->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        })
        ->select('product_id', DB::raw('SUM(qty) as total_qty'))
        ->with('product')
        ->groupBy('product_id')
        ->orderBy('total_qty', 'desc')
        ->take(10)
        ->get();

        return view('reports.index', compact(
            'transactions', 'totalOmzet', 'totalModal', 'totalProfit', 
            'startDate', 'endDate', 'chartData', 'chartMode', 'platformStats','topProducts'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        return Excel::download(new TransactionExport($startDate, $endDate), 'laporan_transaksi.xlsx');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $transaction = Transaction::with('items')->findOrFail($id);
            foreach($transaction->items as $item) {
                Product::where('id', $item->product_id)->increment('stock', $item->qty);
            }
            $transaction->items()->delete();
            $transaction->delete();
        });

        return back()->with('success', 'Transaksi dibatalkan & Stok dikembalikan!');
    }
}