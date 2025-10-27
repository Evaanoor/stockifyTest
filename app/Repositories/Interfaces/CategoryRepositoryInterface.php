<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use App\Models\Category;

interface CategoryRepositoryInterface
{
    /**
     * Mengambil semua data kategori.
     * @return Collection
     */
    public function getAll(): Collection;

    /**
     * Membuat data kategori baru.
     * @param array $data
     * @return Category
     */
    public function create(array $data): Category;

    /**
     * Mencari kategori berdasarkan ID.
     * @param int $id
     * @return Category|null
     */
    public function findById(int $id): ?Category;

    /**
     * Memperbarui data kategori.
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool; // <-- Perubahannya di sini (diubah dari ?Category menjadi bool)

    /**
     * Menghapus data kategori.
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;
}