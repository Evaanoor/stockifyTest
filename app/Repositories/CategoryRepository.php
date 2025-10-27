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
    
    // CREATE: Simpan kategori baru
    public function create(array $data): Category
    {
        return Category::create($data);
    }

    // FIND: Cari kategori berdasarkan ID
    public function findById(int $id): ?Category
    {
        return Category::find($id);
    }
    
    // UPDATE: Perbarui kategori
    public function update(int $id, array $data): bool
    {
        $category = $this->findById($id);
        if ($category) {
            return $category->update($data);
        }
        return false;
    }
    
    // DELETE: Hapus kategori
    public function delete(int $id): bool
    {
        return Category::destroy($id);
    }
}