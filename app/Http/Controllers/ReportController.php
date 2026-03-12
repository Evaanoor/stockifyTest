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
     * Halaman Laporan Stok Barang
     */
    public function stockReport(Request $request)
    {
  
        $filterCategoryId = $request->input('category_id');
 
        $products = $this->productRepo->getProductsFilteredByCategory($filterCategoryId);
   
        $products = $this->productRepo->getAllSortedByName(); 

        $categories = $this->categoryRepo->getAll();

        return view('reports.stock', [
            'products' => $products,
            'categories' => $categories,
            'filterCategoryId' => $filterCategoryId,
        ]);
    }
    public function userActivityReport(Request $request)
    {

        $filterUserId = $request->input('user_id');


        $activities = $this->transactionRepo->getTransactionsByUser($filterUserId);


        $users = $this->userRepo->getAll(); 
        
        return view('reports.user_activity', [
            'activities' => $activities,
            'users' => $users,
            'filterUserId' => $filterUserId,
        ]);
    }
}