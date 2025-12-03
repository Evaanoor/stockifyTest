<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StockTransactionController;
use App\Models\User;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockHistoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\StockController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Rute login
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login',[AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

//rute data user oleh admin
Route::resource('users', UserController::class)
    ->middleware('auth', 'role:admin');

//Route untuk Export dan import Produk khusus admin
Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
//Route untuk Tampilkan Form Import (INI YANG HILANG)
Route::get('/products/import/form', [ProductController::class, 'showImportForm'])->name('products.import.form');
//Route untuk Proses Import
Route::post('/products/import', [ProductController::class, 'import'])->name('products.import.store');

//Rute untuk admin dan manajer
Route::resource('products', ProductController::class)
    ->only(['destroy']) 
    ->middleware('auth', 'role:admin');
Route::resource('products', ProductController::class)
    ->except(['destroy'])
    ->middleware('auth', 'role:admin,manager');
//hanya admin yang boleh mengelola kategori dan data supplier
Route::resource('categories', CategoryController::class)
->middleware('auth', 'role:admin');
Route::resource('suppliers', SupplierController::class)
    ->middleware('auth', 'role:admin');


//Rute untuk manajemen stock (manajer)
Route::middleware(['auth', 'role:manager,admin'])->group(function () {
    // Rute untuk form barang masuk
    Route::get('/stock/in/create', [StockTransactionController::class, 'createIn'])
    ->name('stock.createIn');
    // Rute untuk menyimpan data barang masuk
    Route::post('/stock/in', [StockTransactionController::class, 'storeIn'])
    ->name('stock.storeIn');
    // Rute untuk form barang keluar
    Route::get('/stock/out/create', [StockTransactionController::class, 'createOut'])
    ->name('stock.createOut');
    // Rute untuk menyimpan data barang keluar
    Route::post('/stock/out', [StockTransactionController::class, 'storeOut'])
    ->name('stock.storeOut');
    // Rute untuk menampilkan riwayat stok (History)
    Route::get('/stock/history', [StockHistoryController::class, 'index'])
    ->name('stock.history');
    //rute laporan atau report stock
    Route::get('/reports/stock', [ReportController::class, 'stockReport'])
        ->name('reports.stock');
    //Rute untuk form stock opname
    Route::get('/stock-opname', [StockOpnameController::class, 'index'])->name('stock_opname.index');
    //Rute proses simpan hasil stock opname
    Route::post('/stock-opname', [StockOpnameController::class, 'store'])->name('stock_opname.store');
    //rute untuk konfirmasi stok
    Route::get('/stock/confirmation', [StockTransactionController::class, 'indexPending'])
    ->name('index.stock');
    //rute untuk tombol konfirmnya
    Route::patch('/stock/confirm/{transaction}', [StockTransactionController::class, 'confirmTransaction'])
    ->name('stock.confirmIn');
    //rute untuk cancel
    Route::delete('/stock/cancel/{transaction}', [StockTransactionController::class, 'cancelTransaction'])
    ->name('stock.cancelIn');
});

//Rute untuk staff
// Rute untuk Staff Gudang
Route::middleware(['auth', 'role:staff'])->group(function () {
    
    // Halaman dashboard utama staff 
    Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('staff.dashboard');
    
    // Rute Konfirmasi Stok Masuk 
    Route::post('/transactions/in/{transactionId}/confirm', [StaffController::class, 'confirmIn'])
        ->name('transactions.in.confirm');

    // Rute Konfirmasi Stok Keluar (Milik Anda, sudah diperbaiki)
    Route::post('/transactions/out/{transactionId}/confirm', [StaffController::class, 'confirmOut'])
        ->name('transactions.out.confirm');
});

//Rute default
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();

    if ($user->role === 'Staff') { 
        return redirect()->route('home');
    }
    return redirect()->route('products.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

//Route::name('index-practice')->get('/', function () {
   // return view('pages.practice.index');
//});

//Route::name('practice.')->group(function () {
    //Route::name('first')->get('practice/1', function () {
      //  return view('pages.practice.1');
   // });
   // Route::name('second')->get('practice/2', function () {
   //     return view('pages.practice.2');
   // });
//});
