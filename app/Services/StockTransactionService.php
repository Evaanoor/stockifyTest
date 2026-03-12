<?php

namespace App\Services;

use App\Repositories\Interfaces\StockTransactionRepositoryInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockTransactionService
{
    protected $transactionRepo;
    protected $productRepo;

    public function __construct(
        StockTransactionRepositoryInterface $transactionRepo,
        ProductRepositoryInterface $productRepo
    ) {
        $this->transactionRepo = $transactionRepo;
        $this->productRepo = $productRepo;
    }

    /**
     * Mengkonfirmasi transaksi masuk/keluar dan memperbarui stok produk.
     */
    public function confirmTransaction(int $transactionId): bool
    {

        $transaction = $this->transactionRepo->findPendingById($transactionId);

        if (!$transaction) {

            return false; 
        }

        $product = $this->productRepo->findById($transaction->product_id);

        if (!$product) {
            return false;
        }


        DB::beginTransaction();
        try {

            if ($transaction->type == 'in') {
                $product->stock += $transaction->quantity;
            } else {

                if ($product->stock < $transaction->quantity) {
                    throw new \Exception('Stok tidak mencukupi untuk barang keluar.');
                }
                $product->stock -= $transaction->quantity;
            }
            $product->save();

            $transaction->status = 'confirmed';
            $transaction->save();

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }
}