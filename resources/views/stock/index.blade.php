@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                Konfirmasi Stok Masuk (Pending)
            </h3>
            <a href="{{ route('stock.createIn') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm">
                + Catat Stok Masuk Baru
            </a>
            <a href="{{ route('stock.createOut') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm">
                + Catat Stok Keluar 
            </a>
        </div>

        <div class="p-4 overflow-x-auto">
            <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <th class="px-3 py-2 text-left">Produk</th>
                        <th class="px-3 py-2 text-right">Jumlah</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-left">Diajukan Oleh</th>
                        <th class="px-3 py-2 text-left">Waktu Pengajuan</th>
                        <th class="px-3 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Variabel $pendingTransactions dikirim dari Controller --}}
                    @forelse ($pendingTransactions as $transaction)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            
                            <td class="px-3 py-3">{{ $transaction->product->name ?? 'Produk Dihapus' }}</td>
                            <td class="px-3 py-3 text-right">{{ $transaction->quantity }}</td>
                            <td class="px-3 py-3">
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                    {{ $transaction->status }} {{-- Pasti 'pending' --}}
                                </span>
                            </td>
                            <td class="px-3 py-3">{{ $transaction->user->name ?? 'User Dihapus' }}</td>
                            <td class="px-3 py-3">{{ $transaction->created_at->format('d-m-Y H:i') }}</td>
                            
                            {{-- TOMBOL AKSI --}}
                            <td class="px-3 py-3 text-center">
                                <div class="flex justify-center space-x-2">
                                    {{-- Tombol Confirm --}}
                                    <form action="{{ route('stock.confirmIn', $transaction->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin konfirmasi transaksi ini? Stok akan bertambah.');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                            Confirm
                                        </button>
                                    </form>

                                    {{-- Tombol Cancel --}}
                                    <form action="{{ route('stock.cancelIn', $transaction->id) }}" method="POST" onsubmit="return confirm('Anda yakin ingin membatalkan transaksi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-block px-2 py-0.5 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                            Cancel
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-4 text-center text-gray-500">
                                Tidak ada transaksi yang menunggu konfirmasi.
                            </td>
                        </tr>
                    @endForelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection