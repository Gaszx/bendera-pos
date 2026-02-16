<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Tampilkan daftar
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // Simpan kategori
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name'
        ]);

        Category::create($request->all());

        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    // Hapus kategori
    public function destroy(Category $category)
    {
        // 1. Cek apakah ada produk yang masih menggunakan kategori ini
        $productCount = $category->products()->count();

        if ($productCount > 0) {
            // 2. Jika ada, kirim pesan error dan instruksi
            return back()->with('error', "Kategori '$category->name' tidak bisa dihapus karena masih digunakan oleh $productCount barang. Silakan pindahkan atau hapus barangnya terlebih dahulu.");
        }

        // 3. Jika kosong, baru boleh dihapus
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}