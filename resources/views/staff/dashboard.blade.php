@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">

    {{-- Menampilkan pesan sukses --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-2 bg-green-50 text-green-800 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    {{-- 1: Tugas Barang Masuk (Pending) --}}
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg mb-4">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tugas: Konfirmasi Barang Masuk (Pending)</h3>
        </div>
        <div class="p-4 overflow-x-auto">
            <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <th class="w-12 px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Produk</th>
                        <th class="px-3 py-2 text-right">Jumlah Masuk</th>
                        <th class="px-3 py-2 text-left">Dicatat Oleh</th>
                        <th class="px-3 py-2 text-left">Waktu Dicatat</th>
                        <th class="w-36 px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangMasukPending as $task)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3">{{ $loop->iteration }}</td>
                            <td class="px-3 py-3">{{ $task->product->name }}</td>
                            <td class="px-3 py-3 text-right">{{ $task->quantity }}</td>
                            <td class="px-3 py-3">{{ $task->user->name }}</td>
                            <td class="px-3 py-3">{{ $task->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-3 py-3 text-right">
                                <form action="{{ route('transactions.in.confirm', $task->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white rounded-md text-sm hover:bg-green-700">Konfirmasi</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-4 text-center text-gray-500">Tidak ada tugas barang masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 2: Tugas Barang Keluar (Pending) --}}
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Tugas: Konfirmasi Barang Keluar (Pending)</h3>
        </div>
        <div class="p-4 overflow-x-auto">
            <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <th class="w-12 px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Produk</th>
                        <th class="px-3 py-2 text-right">Jumlah Keluar</th>
                        <th class="px-3 py-2 text-left">Dicatat Oleh</th>
                        <th class="px-3 py-2 text-left">Waktu Dicatat</th>
                        <th class="w-36 px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangKeluarPending as $task)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3">{{ $loop->iteration }}</td>
                            <td class="px-3 py-3">{{ $task->product->name }}</td>
                            <td class="px-3 py-3 text-right">{{ $task->quantity }}</td>
                            <td class="px-3 py-3">{{ $task->user->name }}</td>
                            <td class="px-3 py-3">{{ $task->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-3 py-3 text-right">
                                <form action="{{ route('transactions.out.confirm', $task->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white rounded-md text-sm hover:bg-green-700">Konfirmasi</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-4 text-center text-gray-500">Tidak ada tugas barang keluar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection