<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Picqer\Barcode\BarcodeGeneratorHTML;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk dengan fitur pencarian dan sortir.
     */
    public function index(Request $request)
    {
        $query = Product::with('category');

        // 1. Logika Pencarian (Nama atau Barcode)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('products.name', 'like', '%' . $search . '%')
                  ->orWhere('products.barcode', 'like', '%' . $search . '%');
            });
        }

        // 2. Logika Sortir
        $sortField = $request->get('sort', 'products.created_at');
        $direction = $request->get('direction', 'desc');

        if ($sortField == 'category') {
            $query->join('categories', 'products.category_id', '=', 'categories.id')
                  ->select('products.*')
                  ->orderBy('categories.name', $direction);
        } else {
            // Validasi kolom sortir agar tidak terjadi SQL Injection
            $validSortFields = ['barcode', 'name', 'buy_price', 'sell_price', 'stock', 'created_at'];
            $field = in_array($sortField, $validSortFields) ? 'products.' . $sortField : 'products.created_at';
            $query->orderBy($field, $direction);
        }

        $products = $query->paginate(10)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barcode'     => 'required|unique:products,barcode',
            'name'        => 'required',
            'category_id' => 'required|exists:categories,id',
            'buy_price'   => 'required|numeric|min:0',
            'sell_price'  => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Produk baru berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'barcode'     => 'required|unique:products,barcode,' . $product->id,
            'name'        => 'required',
            'category_id' => 'required|exists:categories,id',
            'buy_price'   => 'required|numeric|min:0',
            'sell_price'  => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Data barang berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        try {
            $product->delete();
            return back()->with('success', 'Barang berhasil dihapus!');
        } catch (\Illuminate\Database\QueryException $e) {
            // Menangani barang yang sudah memiliki riwayat transaksi
            return back()->with('error', 'Barang ini tidak bisa dihapus karena sudah ada riwayat penjualan. Ubah nama menjadi [NON-AKTIF] jika ingin berhenti menjualnya.');
        }
    }

    public function printBarcode($id)
    {
        $product = Product::findOrFail($id);
        $generator = new BarcodeGeneratorHTML();
        $barcode = $generator->getBarcode($product->barcode, $generator::TYPE_CODE_128);
        
        return view('products.barcode', compact('product', 'barcode'));
    }
}