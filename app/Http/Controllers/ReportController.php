<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\StockTransactionRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class ReportController extends Controller
{
    protected $productRepo;
    protected $transactionRepo;
    protected $userRepo;
    protected $categoryRepo;

    public function __construct(ProductRepositoryInterface $productRepo, StockTransactionRepositoryInterface $transactionRepo,
    UserRepositoryInterface $userRepo, CategoryRepositoryInterface $categoryRepo)
    {
        $this->productRepo = $productRepo;
        $this->transactionRepo = $transactionRepo;
        $this->userRepo = $userRepo;
        $this->categoryRepo = $categoryRepo;
    }

    /**
     * Menampilkan halaman Laporan Stok Barang
     */
    public function stockReport(Request $request)
    {
        // mengambil filter dari request
        $filterCategoryId = $request->input('category_id');
        // mengambil produk dengan filter dan eager loading
        $products = $this->productRepo->getProductsFilteredByCategory($filterCategoryId);
        // mengambil semua produk beserta relasi kategori & supplier, urutkan A-Z
        $products = $this->productRepo->getAllSortedByName(); 
        //ambil daftar semua kategori untuk dropdown filter
        $categories = $this->categoryRepo->getAll();

        return view('reports.stock', [
            'products' => $products,
            'categories' => $categories,
            'filterCategoryId' => $filterCategoryId,
        ]);
    }
    public function userActivityReport(Request $request)
    {
        // Ambil filter user_id jika ada
        $filterUserId = $request->input('user_id');

        // Ambil data transaksi dari repository dengan filter user
        $activities = $this->transactionRepo->getTransactionsByUser($filterUserId);

        // Ambil daftar user untuk filter dropdown
        $users = $this->userRepo->getAll(); // <-- Kita perlu inject UserRepository

        return view('reports.user_activity', [
            'activities' => $activities,
            'users' => $users,
            'filterUserId' => $filterUserId,
        ]);
    }
}