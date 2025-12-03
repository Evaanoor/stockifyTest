@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Laporan Stok Barang Saat Ini</h3>
            <div class="flex items-center space-x-2">
                <a href="#" class="inline-flex items-center px-3 py-2 bg-indigo-50 text-indigo-700 text-sm rounded-md hover:bg-indigo-100">Print</a>
                <a href="#" class="inline-flex items-center px-3 py-2 bg-green-50 text-green-700 text-sm rounded-md hover:bg-green-100">Export</a>
            </div>
        </div>

        {{-- - <div class="p-4 border-b border-gray-100 dark:border-gray-700">
            <form action="{{ route('reports.stock') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                <div>
                    <label for="category_id" class="block text-sm text-gray-600 dark:text-gray-300 mb-1">Filter Kategori</label>
                    <select name="category_id" id="category_id" class="w-full rounded-md border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-700 text-sm px-3 py-2">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $filterCategoryId == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                 <div class="flex items-center space-x-2">
                    <button type="submit" class="inline-flex px-3 py-2 bg-blue-600 text-white rounded-md text-sm">Filter</button>
                    <a href="{{ route('reports.stock') }}" class="inline-flex px-3 py-2 bg-gray-100 text-gray-800 rounded-md text-sm">Reset</a>
                </div>
            </form>
        </div>--}}

        <div class="p-4 overflow-x-auto">
            <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <th class="w-12 px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Nama Produk</th>
                        <th class="px-3 py-2 text-left">Kategori</th>
                        <th class="px-3 py-2 text-left">Supplier</th>
                        <th class="px-3 py-2 text-right">Stok Tersedia</th>
                        <th class="px-3 py-2 text-right">Harga Jual</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3">{{ $loop->iteration }}</td>
                            <td class="px-3 py-3">{{ $product->name }}</td>
                            <td class="px-3 py-3">{{ $product->category->name ?? 'N/A' }}</td>
                            <td class="px-3 py-3">{{ $product->supplier->name ?? 'N/A' }}</td>
                            <td class="px-3 py-3 text-right font-semibold">{{ $product->stock }}</td>
                            <td class="px-3 py-3 text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-4 text-center text-gray-500">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection