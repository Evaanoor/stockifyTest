<?php

namespace App\Repositories\Interfaces;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;

interface SupplierRepositoryInterface
{
    /**
     * Mengambil semua data supplier.
     * @return Collection
     */
    public function getAll(): Collection;

    /**
     * Membuat data supplier baru.
     * @param array $data
     * @return Supplier
     */
    public function create(array $data): Supplier;

    /**
     * Mencari supplier berdasarkan ID.
     * @param int $id 
     * @return Supplier|null 
     */
    public function findById(int $id): ?Supplier;
    
    /**
     * Memperbarui data supplier.
     * @param int $id
     * @param array $data 
     * @return bool 
     */
    public function update(int $id, array $data): bool;
    
    /**
     * Menghapus supplier berdasarkan ID.
     * @param int $id 
     * @return bool 
     */
    public function delete(int $id): bool;
}