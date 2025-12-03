<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Models\Product;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Repositories\Interfaces\SupplierRepositoryInterface;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    protected $productService;
    protected $categoryRepository;
    protected $supplierRepository;

    public function __construct(
        ProductService $productService, 
        CategoryRepositoryInterface $categoryRepository, 
        SupplierRepositoryInterface $supplierRepository
    ) {
        $this->productService = $productService;
        $this->categoryRepository = $categoryRepository; 
        $this->supplierRepository = $supplierRepository;
    }

    public function index()
    {
        $products = $this->productService->getAllProducts();

        // menambahkan perhitungan profit di setiap produk
        foreach ($products as $product) {
        $product->profit = ($product->selling_price ?? 0) - ($product->purchase_price ?? 0);
        }
        return view('products.index', ['products' => $products]);
    }

    public function create()
    {
        // Ambil data kategori dan supplier
        $categories = $this->categoryRepository->getAll();
        $suppliers = $this->supplierRepository->getAll();
        
        // Kirim data ke view
        return view('products.create', [
            'categories' => $categories,
            'suppliers' => $suppliers
        ]);
    }

    public function store(Request $request)
    {
        // Validasi data produk utama
        $validatedProduct = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'minimum_stock' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric',
        ]);

        // Validasi data atribut (jika dikirim)
        $validatedAttributes = $request->validate([
            'attribute_names' => 'nullable|array',
            'attribute_names.*' => 'nullable|string|max:255',
            'attribute_values' => 'nullable|array',
            'attribute_values.*' => 'nullable|string|max:255',
        ]);

        // Simpan produk utama
        $product = $this->productService->createProduct($validatedProduct); // Panggil method create biasa

        // Simpan atribut jika ada (tanpa transaction)
        if (!empty($validatedAttributes['attribute_names'])) {
            foreach ($validatedAttributes['attribute_names'] as $index => $name) {
                if (!empty($name) && isset($validatedAttributes['attribute_values'][$index]) && !empty($validatedAttributes['attribute_values'][$index])) {
                    $product->attributes()->create([
                        'name' => $name,
                        'value' => $validatedAttributes['attribute_values'][$index],
                    ]);
                }
            }
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = $this->productService->getProductById($id);
        //dd($product->toArray());
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'purchase_price' => 'required|numeric',
        ]);

        $validatedAttributes = $request->validate([
            'attribute_names' => 'nullable|array',
            'attribute_names.*' => 'nullable|string|max:255',
            'attribute_values' => 'nullable|array',
            'attribute_values.*' => 'nullable|string|max:255',
        ]);
        $product = $this->productService->getProductById($id);
        $this->productService->updateProduct($id, $validated);
        $product->attributes()->delete();


            if (!empty($validatedAttributes['attribute_names'])) {
            foreach ($validatedAttributes['attribute_names'] as $index => $name) {
                // Pastikan nama & nilai tidak kosong
                if (!empty($name) && isset($validatedAttributes['attribute_values'][$index]) && !empty($validatedAttributes['attribute_values'][$index])) {
                    
                    // Panggil relasi di $product, BUKAN di $this->productService
                    $product->attributes()->create([
                        'name' => $name,
                        'value' => $validatedAttributes['attribute_values'][$index],
                    ]);
                }
            }
        }
        $this->productService->updateProduct($id, $validated);
        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->productService->deleteProduct($id);
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
    }
    public function showImportForm()
    {
        return view('products.import'); 
    }
    public function export()
    {
        return Excel::download(new ProductsExport, 'produk-stockify.xlsx');
    }
}

