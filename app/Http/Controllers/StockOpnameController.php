<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\StockTransactionRepositoryInterface;
use App\Models\Product;

class StockOpnameController extends Controller
{
    protected $productRepo;
    protected $transactionRepo;

    public function __construct(
        ProductRepositoryInterface $productRepo,
        StockTransactionRepositoryInterface $transactionRepo
    ) {
        $this->productRepo = $productRepo;
        $this->transactionRepo = $transactionRepo;
    }

    /**
     * Halaman form Stock Opname
     */
    public function index()
    {
 
        $products = Product::orderBy('name', 'asc')->get(); 
        return view('stock_opname.index', ['products' => $products]);
    }

    /**
     * Menyimpan hasil Stock Opname dan membuat transaksi penyesuaian
     */
    public function store(Request $request)
    {

        $request->validate([
            'physical_stock' => 'required|array',
            'physical_stock.*' => 'required|integer|min:0', 
        ]);

        $physicalStocks = $request->input('physical_stock');

        foreach ($physicalStocks as $productId => $physicalCount) {
            $product = $this->productRepo->findById($productId);
            if (!$product) continue;

            $recordedStock = $product->stock;
            $difference = $physicalCount - $recordedStock;

            if ($difference != 0) {
            
                $this->transactionRepo->create([
                    'product_id' => $productId,
                    'user_id' => Auth::id(),
                    'type' => $difference > 0 ? 'in' : 'out',
                    'quantity' => abs($difference),
                    'status' => 'confirmed',
                    'notes' => 'Stock Opname Adjustment',
                ]);

                $product->stock = $physicalCount;
                $product->save();
            }
        }

        return redirect()->back()->with('success', 'Stock opname berhasil disimpan.');
}
}