<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Kolom data
    protected $fillable = [
        'category_id',
        'barcode',
        'name',
        'buy_price',
        'sell_price',
        'stock',
        'image'
    ];

    // Relasi kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}