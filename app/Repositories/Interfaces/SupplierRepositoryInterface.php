<?php

namespace App\Repositories\Interfaces;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;

/**
 * Ini adalah kontrak untuk SupplierRepository.
 * Setiap class repository untuk supplier HARUS memiliki semua method ini.
 */
interface SupplierRepositoryInterface
{
    /**
     * Mengambil semua data supplier.
     * @return Collection
     */
    public function getAll(): Collection;

    /**
     * Membuat data supplier baru.
     * @param array $data Data untuk supplier baru
     * @return Supplier Model supplier yang baru dibuat
     */
    public function create(array $data): Supplier;

    /**
     * Mencari supplier berdasarkan ID.
     * @param int $id ID supplier yang dicari
     * @return Supplier|null Model supplier jika ditemukan, atau null jika tidak
     */
    public function findById(int $id): ?Supplier;
    
    /**
     * Memperbarui data supplier.
     * @param int $id ID supplier yang akan diupdate
     * @param array $data Data baru untuk supplier
     * @return bool True jika berhasil, false jika gagal
     */
    public function update(int $id, array $data): bool;
    
    /**
     * Menghapus supplier berdasarkan ID.
     * @param int $id ID supplier yang akan dihapus
     * @return bool True jika berhasil, false jika gagal
     */
    public function delete(int $id): bool;
}