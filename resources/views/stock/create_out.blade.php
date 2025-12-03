@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">

    {{-- Menampilkan pesan error jika stok tidak cukup --}}
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Catat Transaksi Barang Keluar</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('stock.storeOut') }}" method="POST">
                @csrf
                
                {{-- Dropdown Pilih Produk --}}
                <div class="mb-4">
                    <label for="product_id" class="block mb-2 text-sm font-medium">Produk</label>
                    <select name="product_id" id="product_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required>
                        <option value="">Pilih Produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} (Stok saat ini: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Jumlah --}}
                <div class="mb-4">
                    <label for="quantity" class="block mb-2 text-sm font-medium">Jumlah Keluar</label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" required min="1">
                </div>

                {{-- Catatan --}}
                <div class="mb-4">
                    <label for="notes" class="block mb-2 text-sm font-medium">Catatan (Opsional)</label>
                    <textarea name="notes" id="notes" rows="4" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">{{ old('notes') }}</textarea>
                </div>

                <a href="{{ url()->previous() }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm">
                Batal</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm">
                    Simpan & Ajukan Konfirmasi</button>
            </form>
        </div>
    </div>
</div>
@endsection