@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    <h1 class="text-2xl font-bold mb-4">Import Data Produk</h1>

    {{-- Notifikasi Error/Sukses --}}
    @if (session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger mb-4">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <strong>Terjadi kesalahan validasi:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Pilih File untuk Diimpor</h3>
        </div>
        
        {{-- Form ini harus menggunakan enctype="multipart/form-data" untuk upload file --}}
        <form action="{{ route('products.import.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label for="product_file" class="form-label">File Excel (.xlsx, .xls, .csv)</label>
                    
                    {{-- Input file --}}
                    <input class="form-control" type="file" id="product_file" name="product_file" required accept=".xlsx,.xls,.csv">
                    
                    <small class="form-text text-muted mt-2">
                        Pastikan file Anda menggunakan header kolom yang sesuai (misalnya: `nama_produk`, `kategori`, `supplier`, `harga_jual`, `stok`).
                    </small>
                </div>
            </div>
            <div class="card-footer text-right">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Upload & Proses Impor</button>
            </div>
        </form>
    </div>
</div>
@endsection