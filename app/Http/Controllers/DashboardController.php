<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\StockTransactionRepositoryInterface;
use App\Models\Product;
use App\Models\StockTransaction;

class DashboardController extends Controller
{
    protected $productRepo;
    protected $userRepo;
    protected $transactionRepo;

    public function __construct(
        ProductRepositoryInterface $productRepo,
        UserRepositoryInterface $userRepo,
        StockTransactionRepositoryInterface $transactionRepo
    ) {
        $this->productRepo = $productRepo;
        $this->userRepo = $userRepo;
        $this->transactionRepo = $transactionRepo;
    }

    /**
     * Menampilkan dashboard berdasarkan role
     */
    public function index()
    {
        $role = Auth::user()->role;

        if ($role == 'admin') {
            return $this->adminDashboard();
        } elseif ($role == 'manager') {
            return $this->managerDashboard();
        } elseif ($role == 'staff') {
            return redirect()->route('staff.dashboard');
        }
        return redirect('/');
    }

    /**
     *Dashboard Admin.
     */
    private function adminDashboard()
    {
        $totalProducts = $this->productRepo->count();
        $totalUsers = $this->userRepo->count();
        $pendingTransactions = $this->transactionRepo->getPendingTransactions(); 
        $pendingInCount = $pendingTransactions->where('type', 'in')->count(); 
        $pendingOutCount = $pendingTransactions->where('type', 'out')->count(); 
        $recentTransactions = $this->transactionRepo->getRecentTransactions(5);

        $productsForChart = \App\Models\Product::orderBy('stock', 'desc') 
            ->limit(10) 
            ->pluck('stock', 'name') 
            ->all();

        $recentTransactions = $this->transactionRepo->getRecentTransactions(5);
        return view('dashboard.admin', [
            'totalProducts' => $totalProducts,
            'totalUsers' => $totalUsers,
            'pendingInCount' => $pendingInCount,
            'pendingOutCount' => $pendingOutCount,
            'recentTransactions' => $recentTransactions,
            'productsForChart' => $productsForChart,
        ]);
    }

    /**
     *Dashboard Manajer.
     */
    private function managerDashboard()
    {
        $lowStockProducts = Product::where('stock', '<=', 'minimum_stock')
            ->orderBy('stock', 'asc')
            ->get();
        
        $myRecentTransactions = StockTransaction::where('user_id', Auth::id())
        ->with(['product']) 
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
        return view('dashboard.manager', [
            'lowStockProducts' => $lowStockProducts,
            'myRecentTransactions' => $myRecentTransactions,
        ]);
    }
}