<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // Untuk header kolom
use Maatwebsite\Excel\Concerns\WithMapping;  // Untuk memformat data
use Illuminate\Support\Collection;           // Untuk return type

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Mengambil data dari database
     */
    public function collection(): Collection
    {
        // Ambil semua produk beserta relasinya (Category dan Supplier)
        return Product::with(['category', 'supplier'])->get();
    }

    /**
     * Mendefinisikan header kolom di baris pertama Excel
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nama Produk',
            'Kategori',
            'Supplier',
            'Harga Jual',
            'Stok Tersedia',
            'Stok Minimum',
            'Deskripsi',
            'Dibuat Pada',
        ];
    }

    /**
     * Memetakan data dari model ke kolom Excel
     */
    public function map($product): array
    {
        return [
            $product->id,
            $product->name,
            $product->category->name ?? 'N/A', // Tampilkan nama kategori
            $product->supplier->name ?? 'N/A', // Tampilkan nama supplier
            $product->selling_price,           // Gunakan selling_price
            $product->stock,
            $product->minimum_stock,
            $product->description,
            $product->created_at->format('Y-m-d H:i:s'),
        ];
    }
}