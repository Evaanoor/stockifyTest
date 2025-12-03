@extends('layouts.dashboard')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold mb-4">Tambah Produk Baru</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <strong>Waduh, ada yang salah:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
        
        <div class="mb-4">
            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Nama Produk:</label>
            <input type="text" name="name" required 
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight 
                   focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>
        <div class="mb-4">
                    <label for="category_id" class="block mb-2 text-sm font-medium">Kategori</label>
                    <select name="category_id" id="category_id" class="bg-gray-50 border ... block w-full p-2.5" required>
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="supplier_id" class="block mb-2 text-sm font-medium">Supplier</label>
                    <select name="supplier_id" id="supplier_id" class="bg-gray-50 border ... block w-full p-2.5" required>
                        <option value="">Pilih Supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                    @error('supplier_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="minimum_stock" class="block mb-2 text-sm font-medium">Stok Minimum</label>
                    <input type="number" name="minimum_stock" id="minimum_stock" value="{{ old('minimum_stock', 5) }}" class="bg-gray-50 border ... block w-full p-2.5" required min="0">
                    @error('minimum_stock') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Deskripsi:</label>
            <textarea name="description" class="border rounded w-full p-2"></textarea>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Harga:</label>
            <input type="number" name="price" required 
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none 
                   focus:shadow-outline dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Stok:</label>
            <input type="number" name="stock" required class="border rounded w-full p-2">
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Harga Beli:</label>
            <input type="number" name="purchase_price" required 
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 
                leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 
                dark:border-gray-600 dark:text-white">
        </div>
        <button type="submit" 
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            Simpan
        </button>
    </form>
</div>
@endsection