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
     * Form untuk mencatat barang masuk 
     */
    public function createIn()
    {
        $products = $this->productRepo->getAll();
        return view('stock.create_in', ['products' => $products]);
    }

    /**
     * Form pencatatan barang keluar
     */
    public function createOut()
    {
        $products = $this->productRepo->getAll();
        return view('stock.create_out', ['products' => $products]);
    }

    /**
     * Menyimpan data barang masuk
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
            'user_id' => Auth::id(), 
            'type' => 'in',
            'quantity' => $data['quantity'],
            'status' => 'pending', 
            'notes' => $data['notes'],
        ]);

        // Rute ke halaman dashboard manajer
        return redirect()->route('products.index')->with('success', 'Transaksi barang masuk berhasil dicatat dan menunggu konfirmasi.');
    }

    /**
     * Menyimpan data barang keluar
     */
    public function storeOut(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $product = $this->productRepo->findById($data['product_id']);
        if ($product->stock < $data['quantity']) {
            return redirect()->back()->withInput()->with('error', 'Stok tidak mencukupi. Stok saat ini: ' . $product->stock);
        }

        $this->transactionRepo->create([
            'product_id' => $data['product_id'],
            'user_id' => Auth::id(), 
            'type' => 'out', 
            'quantity' => $data['quantity'],
            'status' => 'pending', 
            'notes' => $data['notes'],
        ]);
        return redirect()->route('products.index')->with('success', 'Transaksi barang keluar berhasil dicatat dan menunggu konfirmasi.');
    }
    public function indexPending(Request $request)
    {

        $pendingTransactions = StockTransaction::where('status', 'pending')
                                            ->with('product', 'user') // Eager load relasi
                                            ->orderBy('created_at', 'desc')
                                            ->get();


        return view('stock.index', [
            'pendingTransactions' => $pendingTransactions
        ]);
    }

    /**
     * Mengkonfirmasi transaksi stok dengan tombol
     */
    public function confirmTransaction(StockTransaction $transaction)
    {

        if ($transaction->status != 'pending') {
            return redirect()->route('index.stock')->with('error', 'Transaksi ini sudah diproses.');
        }


        $product = Product::find($transaction->product_id);

   
        if ($transaction->type == 'in') {
            $product->stock += $transaction->quantity; 
        } else {

            if ($product->stock < $transaction->quantity) {
                 return redirect()->route('index.stock')->with('error', 'Stok produk tidak mencukupi.');
            }
            $product->stock -= $transaction->quantity; 
        }
        $product->save();


        $transaction->status = 'confirmed';
        $transaction->save();

        return redirect()->route('index.stock')->with('success', 'Transaksi berhasil dikonfirmasi.');
    }

    /**
     * Membatalkan transaksi stok dengan tombol
     */
    public function cancelTransaction(StockTransaction $transaction)
    {

        if ($transaction->status != 'pending') {
            return redirect()->route('index.stock')->with('error', 'Transaksi ini sudah diproses.');
        }

        $transaction->status = 'cancelled';
        $transaction->save();

        return redirect()->route('index.stock')->with('success', 'Transaksi berhasil dibatalkan.');
    }

}