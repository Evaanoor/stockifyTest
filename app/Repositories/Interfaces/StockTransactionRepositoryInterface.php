<?php

namespace App\Repositories\Interfaces;

use App\Models\StockTransaction;
use Illuminate\Database\Eloquent\Collection;

interface StockTransactionRepositoryInterface
{
    public function create(array $data): StockTransaction;
    public function getPendingTransactions(): Collection;
    public function findPendingById(int $id): ?StockTransaction;
    public function getRecentTransactions(int $limit = 5): Collection;
    public function getAllPaginated(int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    public function getTransactionsByUser(?int $userId): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
}