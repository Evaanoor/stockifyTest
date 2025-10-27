<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\StockTransactionRepositoryInterface;

class StockTransactionController extends Controller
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
     * Menampilkan form untuk mencatat barang MASUK (Tugas Manajer).
     */
    public function createIn()
    {
        $products = $this->productRepo->getAll();
        return view('stock.create_in', ['products' => $products]);
    }

    //pencatatan barang keluar
    public function createOut()
    {
        $products = $this->productRepo->getAll();
        return view('stock.create_out', ['products' => $products]);
    }

    /**
     * Menyimpan data barang MASUK (Tugas Manajer).
     */
    public function storeIn(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $this->transactionRepo->create([
            'product_id' => $data['product_id'],
            'user_id' => Auth::id(), // ID Manajer yang sedang login
            'type' => 'in',
            'quantity' => $data['quantity'],
            'status' => 'pending', // Menunggu konfirmasi Staff
            'notes' => $data['notes'],
        ]);

        // Nanti kita arahkan ke halaman dashboard manajer
        return redirect()->route('products.index')->with('success', 'Transaksi barang masuk berhasil dicatat dan menunggu konfirmasi.');
    }

    //menyimpan data barang keluar
    public function storeOut(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        // Validasi tambahan: Cek apakah stok mencukupi
        $product = $this->productRepo->findById($data['product_id']);
        if ($product->stock < $data['quantity']) {
            return redirect()->back()->withInput()->with('error', 'Stok tidak mencukupi. Stok saat ini: ' . $product->stock);
        }

        $this->transactionRepo->create([
            'product_id' => $data['product_id'],
            'user_id' => Auth::id(), // ID Manajer yang sedang login
            'type' => 'out', // Tipe transaksi adalah 'out'
            'quantity' => $data['quantity'],
            'status' => 'pending', // Menunggu konfirmasi Staff
            'notes' => $data['notes'],
        ]);
        return redirect()->route('products.index')->with('success', 'Transaksi barang keluar berhasil dicatat dan menunggu konfirmasi.');
    }
}