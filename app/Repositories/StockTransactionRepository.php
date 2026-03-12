<?php

namespace App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\StockTransaction;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Interfaces\StockTransactionRepositoryInterface;


class StockTransactionRepository implements StockTransactionRepositoryInterface
{
    public function create(array $data): StockTransaction
    {
        return StockTransaction::create($data);
    }

    public function getPendingTransactions(): Collection
    {

        return StockTransaction::with(['product', 'user'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();
    }
    public function findPendingById(int $id): ?StockTransaction
    {
        return StockTransaction::where('id', $id)
                            ->where('status', 'pending')
                            ->first();
    }
    public function getRecentTransactions(int $limit = 5): Collection
    {
        return StockTransaction::with(['product', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return StockTransaction::with(['product', 'user']) 
            ->orderBy('created_at', 'desc')
            ->paginate($perPage); 
    }
    public function getTransactionsByUser(?int $userId): LengthAwarePaginator
    {
        $query = StockTransaction::with(['product', 'user'])
                ->orderBy('created_at', 'desc');

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->paginate(15); 
    }
}