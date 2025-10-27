<?php

namespace App\Services;

use App\Repositories\SupplierRepository;
use Illuminate\Database\Eloquent\Collection;

class SupplierService
{
    protected $supplierRepository;
    
    // Dependency Injection dari Repository
    public function __construct(SupplierRepository $supplierRepository)
    {
        $this->supplierRepository = $supplierRepository;
    }
    
    // Ambil semua supplier
    public function getAllSuppliers(): Collection
    {
        return $this->supplierRepository->getAll();
    }
    
    // Buat supplier baru
    public function createSupplier(array $data)
    {
        return $this->supplierRepository->create($data);
    }

    // Cari supplier
    public function getSupplierById(int $id)
    {
        return $this->supplierRepository->findById($id);
    }

    // Update supplier
    public function updateSupplier(int $id, array $data)
    {
        return $this->supplierRepository->update($id, $data);
    }
    
    // Hapus supplier
    public function deleteSupplier(int $id)
    {
        return $this->supplierRepository->delete($id);
    }
}