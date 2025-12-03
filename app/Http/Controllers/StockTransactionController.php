<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\StockTransactionRepositoryInterface;
use App\Models\StockTransaction; 
use App\Models\Product;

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
    public function indexPending(Request $request)
    {
        // 1. Ambil HANYA transaksi yang statusnya 'pending'
        $pendingTransactions = StockTransaction::where('status', 'pending')
                                            ->with('product', 'user') // Eager load relasi
                                            ->orderBy('created_at', 'desc')
                                            ->get();

        // 2. Kirim data ke view 'stock.index'
        // Variabel $pendingTransactions harus sama dengan di file Blade Anda
        return view('stock.index', [
            'pendingTransactions' => $pendingTransactions
        ]);
    }

    /**
     * FUNGSI BARU #2
     * Mengkonfirmasi transaksi stok (dipanggil oleh tombol 'Confirm').
     * Ini dipanggil oleh route 'stock.confirmIn'.
     */
    public function confirmTransaction(StockTransaction $transaction)
    {
        // 1. Cek dulu, jangan sampai dikonfirmasi dua kali
        if ($transaction->status != 'pending') {
            return redirect()->route('index.stock')->with('error', 'Transaksi ini sudah diproses.');
        }

        // 2. Ambil produk terkait
        $product = Product::find($transaction->product_id);

        // 3. Update stok produk
        if ($transaction->type == 'in') {
            $product->stock += $transaction->quantity; // Tambah stok
        } else {
            // Untuk barang keluar, cek dulu stoknya cukup atau tidak
            if ($product->stock < $transaction->quantity) {
                 return redirect()->route('index.stock')->with('error', 'Stok produk tidak mencukupi.');
            }
            $product->stock -= $transaction->quantity; // Kurangi stok
        }
        $product->save();

        // 4. Update status transaksi
        $transaction->status = 'confirmed';
        $transaction->save();

        return redirect()->route('index.stock')->with('success', 'Transaksi berhasil dikonfirmasi.');
    }

    /**
     * FUNGSI BARU #3
     * Membatalkan transaksi stok (dipanggil oleh tombol 'Cancel').
     * Ini dipanggil oleh route 'stock.cancelIn'.
     */
    public function cancelTransaction(StockTransaction $transaction)
    {
        // 1. Cek dulu
        if ($transaction->status != 'pending') {
            return redirect()->route('index.stock')->with('error', 'Transaksi ini sudah diproses.');
        }

        // 2. Langsung ubah status (stok tidak perlu diubah)
        $transaction->status = 'cancelled';
        $transaction->save();

        return redirect()->route('index.stock')->with('success', 'Transaksi berhasil dibatalkan.');
    }

}