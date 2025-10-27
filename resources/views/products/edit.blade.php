@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


@extends('layouts.dashboard')

@section('content')
<div class="p-6">
    <h1 class="text-3xl font-bold mb-6">Edit Produk: {{ $product->name }}</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Nama Produk:</label>
            <input type="text" name="name" value="{{ $product->name }}" required
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 
                   leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Harga:</label>
            <input type="number" name="price" value="{{ $product->price }}" required
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none 
                   focus:shadow-outline dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Stock:</label>
            <input type="number" name="stock" value="{{ $product->stock }}" required
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none 
                   focus:shadow-outline dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Harga Beli:</label>
            <input type="number" name="purchase_price" value="{{ $product->purchase_price }}" 
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 
                leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 
                dark:border-gray-600 dark:text-white">
        </div>
        {{-- Bagian Atribut --}}
        <h4 class="text-lg font-semibold mt-6 mb-2">Atribut Produk</h4>
        <div id="product-attributes" class="border p-3 rounded mb-4 space-y-2">
            {{-- Loop melalui atribut yang sudah ada --}}
            @forelse ($product->attributes as $attribute)
                <div class="grid grid-cols-2 gap-4 attribute-row">
                    <div>
                        <label class="block mb-1 text-sm font-medium">Nama Atribut</label>
                        <input type="text" name="attribute_names[]" class="bg-gray-50 border ... block w-full p-2.5" value="{{ $attribute->name }}">
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium">Nilai Atribut</label>
                        <input type="text" name="attribute_values[]" class="bg-gray-50 border ... block w-full p-2.5" value="{{ $attribute->value }}">
                    </div>
                    {{-- Tombol hapus per baris bisa ditambahkan di sini (butuh JS) --}}
                </div>
            @empty
                {{-- Tampilkan satu baris kosong jika belum ada atribut --}}
                <div class="grid grid-cols-2 gap-4 attribute-row">
                    <div>
                        <label class="block mb-1 text-sm font-medium">Nama Atribut</label>
                        <input type="text" name="attribute_names[]" class="bg-gray-50 border ... block w-full p-2.5" placeholder="Contoh: Ukuran">
                    </div>
                    <div>
                        <label class="block mb-1 text-sm font-medium">Nilai Atribut</label>
                        <input type="text" name="attribute_values[]" class="bg-gray-50 border ... block w-full p-2.5" placeholder="Contoh: L">
                    </div>
                </div>
            @endforelse
        </div>
        {{-- Tombol untuk menambah baris atribut baru (butuh JS) --}}
        <button type="button" id="add-attribute-btn" class="btn btn-secondary btn-sm mb-4">Tambah Atribut Lain</button>

        <button type="submit"
                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            Update
        </button>
    </form>
</div>
@endsection