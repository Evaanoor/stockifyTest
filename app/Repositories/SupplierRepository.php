<?php

namespace App\Repositories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Interfaces\SupplierRepositoryInterface;

class SupplierRepository implements SupplierRepositoryInterface
{
    // READ: Ambil semua data Supplier
    public function getAll(): Collection
    {
        return Supplier::all();
    }
    
    // CREATE: Simpan supplier baru
    public function create(array $data): Supplier
    {
        return Supplier::create($data);
    }

    // FIND: Cari supplier berdasarkan ID
    public function findById(int $id): ?Supplier
    {
        return Supplier::find($id);
    }
    
    // UPDATE: Perbarui supplier
    public function update(int $id, array $data): bool
    {
        $supplier = $this->findById($id);
        if ($supplier) {
            return $supplier->update($data);
        }
        return false;
    }
    
    // DELETE: Hapus supplier
    public function delete(int $id): bool
    {
        return Supplier::destroy($id);
    }
}