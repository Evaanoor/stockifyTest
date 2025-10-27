<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use Illuminate\Database\Eloquent\Collection;

class CategoryService
{
    protected $categoryRepository;
    
    // Dependency Injection dari Repository
    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }
    
    // Ambil semua kategori
    public function getAllCategories(): Collection
    {
        return $this->categoryRepository->getAll();
    }
    
    // Buat kategori baru
    public function createCategory(array $data)
    {
        return $this->categoryRepository->create($data);
    }

    // Cari kategori
    public function getCategoryById(int $id)
    {
        return $this->categoryRepository->findById($id);
    }

    // Update kategori
    public function updateCategory(int $id, array $data)
    {
        return $this->categoryRepository->update($id, $data);
    }
    
    // Hapus kategori
    public function deleteCategory(int $id)
    {
        return $this->categoryRepository->delete($id);
    }
}