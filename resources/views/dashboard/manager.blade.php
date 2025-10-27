@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    <h1 class="text-2xl font-bold mb-4 text-gray-900 dark:text-white">Dashboard Manajer Gudang</h1>

    {{-- Bagian 1: Produk Stok Menipis --}}
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg mb-6">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">🚨 Produk Stok Menipis (Di Bawah 10)</h3>
        </div>
        <div class="p-4 overflow-x-auto">
            <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <th class="px-3 py-2 text-left">Nama Produk</th>
                        <th class="w-36 px-3 py-2 text-left">Stok Tersisa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lowStockProducts as $product)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3">{{ $product->name }}</td>
                            <td class="px-3 py-3"><span class="inline-block px-2 py-1 text-sm font-semibold rounded-md bg-red-50 text-red-700 dark:bg-red-700 dark:text-white">{{ $product->stock }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="px-3 py-4 text-center text-gray-500">Tidak ada produk yang stoknya menipis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Bagian 2: Aktivitas Transaksi Saya --}}
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Aktivitas Transaksi Terakhir Saya</h3>
        </div>
        <div class="p-4 overflow-x-auto">
            <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <th class="px-3 py-2 text-left">Waktu</th>
                        <th class="px-3 py-2 text-left">Produk</th>
                        <th class="px-3 py-2 text-left">Tipe</th>
                        <th class="px-3 py-2 text-right">Jumlah</th>
                        <th class="px-3 py-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($myRecentTransactions as $transaction)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3 text-sm">{{ $transaction->created_at->diffForHumans() }}</td>
                            <td class="px-3 py-3">{{ $transaction->product->name ?? 'N/A' }}</td>
                            <td class="px-3 py-3">{{ ucfirst($transaction->type) }}</td>
                            <td class="px-3 py-3 text-right font-medium">{{ $transaction->quantity }}</td>
                            <td class="px-3 py-3"><span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">{{ ucfirst($transaction->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-gray-500">Anda belum mencatat transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection