<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Omzet Hari Ini
        $omzetHariIni = Transaction::whereDate('created_at', Carbon::today())->sum('total_amount');

        // 2. Hitung Jumlah Transaksi Hari Ini
        $transaksiHariIni = Transaction::whereDate('created_at', Carbon::today())->count();

        // 3. Total Produk & Stok Menipis
        $totalProduk = Product::count();
        $stokMenipis = Product::where('stock', '<=', 10)->get();

        $topProducts = TransactionItem::select('product_id', DB::raw('SUM(qty) as total_qty'))
        ->with('product')
        ->groupBy('product_id')
        ->orderBy('total_qty', 'desc')
        ->take(5)
        ->get();

        return view('dashboard', compact(
            'omzetHariIni', 
            'transaksiHariIni', 
            'totalProduk', 
            'stokMenipis',
            'topProducts'
        ));
    }
}