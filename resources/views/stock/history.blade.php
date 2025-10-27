@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Riwayat Transaksi Stok</h3>
        </div>
        <div class="p-4 overflow-x-auto">
            <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <th class="w-12 px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Produk</th>
                        <th class="px-3 py-2 text-left">Tipe</th>
                        <th class="px-3 py-2 text-right">Jumlah</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-left">Dicatat Oleh</th>
                        <th class="px-3 py-2 text-left">Waktu Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3">{{ $loop->iteration + $transactions->firstItem() - 1 }}</td>
                            <td class="px-3 py-3">{{ $transaction->product->name ?? 'Produk Dihapus' }}</td>
                            <td class="px-3 py-3">
                                @if ($transaction->type == 'in')
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-green-100 text-green-800">Masuk</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800">Keluar</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-right">{{ $transaction->quantity }}</td>
                            <td class="px-3 py-3">
                                @if ($transaction->status == 'pending')
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-800">Pending</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-blue-100 text-blue-800">Confirmed</span>
                                @endif
                            </td>
                            <td class="px-3 py-3">{{ $transaction->user->name ?? 'User Dihapus' }}</td>
                            <td class="px-3 py-3">{{ $transaction->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-4 text-center text-gray-500">Belum ada riwayat transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 rounded-b-lg">
            <div class="flex items-center justify-end">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection