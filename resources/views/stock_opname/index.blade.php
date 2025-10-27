@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    {{-- Notifikasi Sukses/Error --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-2 bg-green-50 text-green-800 rounded-md">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 px-4 py-2 bg-red-50 text-red-800 rounded-md">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-4 px-4 py-2 bg-red-50 text-red-800 rounded-md">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Form Stock Opname</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Cocokkan stok fisik dengan stok tercatat. Isi kolom Stok Fisik lalu simpan.</p>
        </div>

        <form action="{{ route('stock_opname.store') }}" method="POST">
            @csrf
            <div class="p-4 overflow-x-auto">
                <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                            <th class="px-3 py-2 text-left">Nama Produk</th>
                            <th class="w-36 px-3 py-2 text-center">Stok Tercatat</th>
                            <th class="w-48 px-3 py-2 text-center">Stok Fisik (Hasil Hitung)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                                <td class="px-3 py-3 align-top">{{ $product->name }}</td>
                                <td class="px-3 py-3 align-top text-center font-medium">{{ $product->stock }}</td>
                                <td class="px-3 py-3 align-top text-center">
                                    <input type="number"
                                           name="physical_stock[{{ $product->id }}]"
                                           class="w-full max-w-[160px] mx-auto text-center border border-gray-200 dark:border-gray-700 rounded-md px-2 py-1 bg-white dark:bg-gray-900 text-sm"
                                           value="{{ old('physical_stock.'.$product->id, $product->stock) }}"
                                           min="0"
                                           required>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-4 text-center text-gray-500">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 rounded-b-lg flex items-center justify-end space-x-2">
                <a href="{{ url()->previous() }}" class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200">Batal</a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md shadow hover:bg-blue-700" onclick="return confirm('Apakah Anda yakin data stok fisik sudah benar?')">Simpan Hasil Stock Opname</button>
            </div>
        </form>
    </div>
</div>
@endsection