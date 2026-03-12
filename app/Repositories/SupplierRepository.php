<?php

namespace App\Repositories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Interfaces\SupplierRepositoryInterface;

class SupplierRepository implements SupplierRepositoryInterface
{
    // READ
    public function getAll(): Collection
    {
        return Supplier::all();
    }
    
    // CREATE
    public function create(array $data): Supplier
    {
        return Supplier::create($data);
    }

    // FIND
    public function findById(int $id): ?Supplier
    {
        return Supplier::find($id);
    }
    
    // UPDATE
    public function update(int $id, array $data): bool
    {
        $supplier = $this->findById($id);
        if ($supplier) {
            return $supplier->update($data);
        }
        return false;
    }
    
    // DELETE
    public function delete(int $id): bool
    {
        return Supplier::destroy($id);
    }
}