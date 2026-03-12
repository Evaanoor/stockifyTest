<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryRepository implements CategoryRepositoryInterface
{
    // READ: Ambil semua data kategori
    public function getAll(): Collection
    {
        return Category::all();
    }
    
    // CREATE
    public function create(array $data): Category
    {
        return Category::create($data);
    }

    // FIND
    public function findById(int $id): ?Category
    {
        return Category::find($id);
    }
    
    // UPDATE
    public function update(int $id, array $data): bool
    {
        $category = $this->findById($id);
        if ($category) {
            return $category->update($data);
        }
        return false;
    }
    
    // DELETE
    public function delete(int $id): bool
    {
        return Category::destroy($id);
    }
}