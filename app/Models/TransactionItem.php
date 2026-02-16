<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    use HasFactory;

    // Kolom data
    protected $fillable = [
        'transaction_id',
        'product_id',
        'qty',
        'base_price',
        'sell_price'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
    
    // Data barang
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}