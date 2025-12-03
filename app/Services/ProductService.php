<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    // ambil semua produk
    public function getAllProducts()
    {
        return Product::with('attributes')->latest()->get();
    }

    // buat produk baru
    public function createProduct(array $data)
    {
        return $this->productRepository->create($data);
    }

    //menyimpan produk beserta atribut
    public function createProductWithAttributes(array $productData, ?array $attributeData): Product
    {
        DB::beginTransaction(); // Mulai transaction
        try {
            // 1. Simpan produk utama
            $product = $this->productRepository->create($productData);

            // 2. Simpan atribut jika ada
            if (!empty($attributeData['attribute_names'])) {
                foreach ($attributeData['attribute_names'] as $index => $name) {
                    // Pastikan nama dan nilai ada & tidak kosong
                    if (!empty($name) && isset($attributeData['attribute_values'][$index]) && !empty($attributeData['attribute_values'][$index])) {
                        $product->attributes()->create([ // Memanggil relasi 'attributes' di model Product
                            'name' => $name,
                            'value' => $attributeData['attribute_values'][$index],
                        ]);
                    }
                }
            }

            DB::commit(); // Konfirmasi perubahan
            return $product; // Kembalikan produk yang baru dibuat

        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan jika ada error
            // Lempar exception agar Controller bisa menangani dan menampilkan pesan error
            throw new \Exception('Gagal menyimpan produk: ' . $e->getMessage()); 
        }
    }

    // ambil satu produk berdasarkan id
    public function getProductById($id)
    {
        return $this->productRepository->findById($id);
    }

    // update produk
    public function updateProduct($id, array $data)
    {
        return $this->productRepository->update($id, $data);
    }

    // hapus produk
    public function deleteProduct($id)
    {
        return $this->productRepository->delete($id);
    }
}