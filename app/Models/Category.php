<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Kolom data
    protected $fillable = ['name'];

    // Relasi produk
    public function products()
    {
        // Menghubungkan kategori ke tabel produk
        return $this->hasMany(Product::class);
    }
}