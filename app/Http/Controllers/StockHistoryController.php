<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\StockTransactionRepositoryInterface;

class StockHistoryController extends Controller
{
    protected $transactionRepo;

    public function __construct(StockTransactionRepositoryInterface $transactionRepo)
    {
        $this->transactionRepo = $transactionRepo;
    }

    /**
     * Menampilkan halaman riwayat transaksi stok
     */
    public function index()
    {
        $transactions = $this->transactionRepo->getAllPaginated();
        return view('stock.history', ['transactions' => $transactions]);
    }
}