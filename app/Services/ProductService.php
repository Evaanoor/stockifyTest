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

    public function getAllProducts()
    {
        return Product::with('attributes')->latest()->get();
    }

    public function createProduct(array $data)
    {
        return $this->productRepository->create($data);
    }

    public function createProductWithAttributes(array $productData, ?array $attributeData): Product
    {
        DB::beginTransaction(); 
        try {

            $product = $this->productRepository->create($productData);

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

            DB::commit(); 
            return $product; 

        } catch (\Exception $e) {
            DB::rollBack(); 
            
            throw new \Exception('Gagal menyimpan produk: ' . $e->getMessage()); 
        }
    }

    public function getProductById($id)
    {
        return $this->productRepository->findById($id);
    }

    public function updateProduct($id, array $data)
    {
        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct($id)
    {
        return $this->productRepository->delete($id);
    }
}