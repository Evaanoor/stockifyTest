<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Interfaces\ProductRepositoryInterface;


class ProductRepository implements ProductRepositoryInterface
{
    public function getAllSortedByName(): Collection
    {
        return Product::with(['category', 'supplier'])
            ->orderBy('name', 'asc') // Urutkan berdasarkan nama A-Z
            ->get();
    }
    public function getProductsFilteredByCategory(?int $categoryId): Collection
    {
        $query = Product::with(['category', 'supplier'])
            ->orderBy('name', 'asc');

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        return $query->get();
    }
    public function count() : int
    {
        return Product::count();
    }
    public function getAll(): Collection 
    {
        return Product::with(['category', 'supplier'])->get();
    }

    public function findById($id): ?product
    {
        return Product::with('attributes')->findOrFail($id);
    }

    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function update(int $id, array $data): Product
    {
        $product = Product::findOrFail($id);
        $product->update($data);
        return $product;
    }

    public function delete(int $id): bool
    {
        return (bool) Product::destroy($id);
    }
}
