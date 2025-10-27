@extends('layouts.dashboard')

@section('content')
<div class="container-fluid p-4">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Daftar Produk</h3>
            <div class="flex items-center space-x-2">
                <a href="{{ route('products.create') }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded-md shadow hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i> Tambah Produk
                </a>
                @if (Auth::check() && Auth::user()->role == 'admin')
                    <a href="{{ route('products.import.form') }}" class="inline-flex items-center px-3 py-2 bg-indigo-50 text-indigo-700 text-sm rounded-md hover:bg-indigo-100">
                        <i class="fas fa-upload mr-2"></i> Import
                    </a>
                    <a href="{{ route('products.export') }}" class="inline-flex items-center px-3 py-2 bg-green-50 text-green-700 text-sm rounded-md hover:bg-green-100">
                        <i class="fas fa-download mr-2"></i> Export
                    </a>
                @endif
            </div>
        </div>

        <div class="p-4 overflow-x-auto">
            @if (session('success'))
                <div class="mb-4 px-4 py-2 bg-green-50 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if(isset($products) && count($products) > 0)
                <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                            <th class="px-3 py-2 text-left">Nama</th>
                            <th class="px-3 py-2 text-left">Harga</th>
                            <th class="w-48 px-3 py-2 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                                <td class="px-3 py-3 align-top">{{ $product->name }}</td>
                                <td class="px-3 py-3 align-top">{{ $product->price }}</td>
                                <td class="px-3 py-3 align-top text-right">
                                    <div class="inline-flex items-center justify-end space-x-2">
                                        <a href="{{ route('products.edit', $product->id) }}" class="inline-flex items-center px-3 py-1.5 bg-yellow-50 text-yellow-800 rounded-md text-sm hover:bg-yellow-100">Edit</a>
                                        @if(auth()->user()->isAdmin())
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" onclick="return confirm('Yakin ingin menghapus produk ini?')" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="mt-4 text-gray-600 dark:text-gray-300">Tidak ada produk tersedia.</p>
            @endif
        </div>
    </div>
</div>
@endsection
