<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // 1. mendefinisikan kolom yang bisa diisi
    protected $fillable = [
        'name',
        'description',
    ];

    // 2. Relasi: Satu Category memiliki banyak Product
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}