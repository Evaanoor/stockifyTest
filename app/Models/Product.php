<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\ProductAttribute;
use App\Models\StockTransaction;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'supplier_id',
        'name',
        'price',
        'stock',
        'description',
        'purchase_price',
        'selling_price',
        'image',
        'minimum_stock',
    ];

    // ===============================================
    // RELASI ELOQUENT 
    // ===============================================

    // Relasi: Product dimiliki oleh satu Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Product dimiliki oleh satu Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relasi: Product memiliki banyak Atribut (misalnya warna, ukuran)
    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    // Relasi: Product memiliki banyak Transaksi Stok
    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }
}
