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
        // Temukan transaksi yang masih pending
        $transaction = $this->transactionRepo->findPendingById($transactionId);

        if (!$transaction) {
            // Transaksi tidak ditemukan atau sudah dikonfirmasi
            return false; 
        }

        // Temukan produk terkait
        $product = $this->productRepo->findById($transaction->product_id);

        if (!$product) {
            // Produk tidak ditemukan (aneh, tapi perlu dicek)
            return false;
        }

        // Gunakan DB Transaction untuk memastikan kedua update berhasil
        DB::beginTransaction();
        try {
            // 1. Update Stok Produk
            if ($transaction->type == 'in') {
                $product->stock += $transaction->quantity;
            } else {
                // Cek jika stok mencukupi untuk barang keluar
                if ($product->stock < $transaction->quantity) {
                    throw new \Exception('Stok tidak mencukupi untuk barang keluar.');
                }
                $product->stock -= $transaction->quantity;
            }
            $product->save();

            // 2. Update Status Transaksi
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