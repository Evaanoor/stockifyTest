<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\StockTransactionRepositoryInterface;
use App\Services\StockTransactionService;

class StaffController extends Controller
{
    protected $transactionRepo;
    protected $stockService;

    public function __construct(StockTransactionRepositoryInterface $transactionRepo, StockTransactionService $stockService)
    {
        $this->transactionRepo = $transactionRepo;
        $this->stockService= $stockService;
        
    }

    public function index()
    { 
        // logic untuk mengambil daftar barang masuk/keluar yang harus dikonfirmasi
        $barangMasukPending = collect();
        $barangKeluarPending = collect();
        return view('staff.dashboard', compact('barangMasukPending', 'barangKeluarPending')); 
    }

    // Method untuk konfirmasi penerimaan barang (dipanggil oleh form)
    public function confirmIn(Request $request, $transactionId)
    {
        $success = $this->stockService->confirmTransaction($transactionId);

        if ($success) {
            return redirect()->back()->with('success', 'Penerimaan barang berhasil dikonfirmasi.');
        }
        return redirect()->back()->with('error', 'Gagal mengkonfirmasi. Transaksi mungkin sudah diproses atau stok tidak cukup.');
    }

    // Method untuk konfirmasi pengeluaran barang (dipanggil oleh form)
    public function confirmOut(Request $request, $transactionId)
    {
        $success = $this->stockService->confirmTransaction($transactionId);
        
        if ($success) {
            return redirect()->back()->with('success', 'Pengeluaran barang berhasil dikonfirmasi.');
        }
        return redirect()->back()->with('error', 'Gagal mengkonfirmasi. Transaksi mungkin sudah diproses atau stok tidak cukup.');
    }
    }
