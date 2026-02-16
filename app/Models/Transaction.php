<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Kolom data
    protected $fillable = [
        'user_id',
        'transaction_code',
        'platform',
        'customer_name',
        'total_amount'
    ];

    // Detail transaksi
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    // Data kasir
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}