<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransaction extends Model
{
    use HasFactory;
    protected $table = 'stock_transaction';
    protected $fillable = [
        'product_id',
        'user_id',
        'type', // Masuk/Keluar
        'quantity',
        'date',
        'status', // Pending/Diterima/Dikeluarkan
        'notes',
    ];
    
    // Relasi: Transaksi dimiliki oleh satu Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    // Relasi: Transaksi dilakukan oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
