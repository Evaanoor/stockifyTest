@extends('layouts.dashboard')
@section('content')

<div class="container-fluid p-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail Kategori</h3>
        </div>
        <div class="card-body">
            <h1>Nama Kategori: {{ $category->name }}</h1>
            <p>ID: {{ $category->id }}</p>
            <p>Dibuat pada: {{ $category->created_at }}</p>
        </div>
        <div class="card-footer">
            <a href="{{ route('categories.index') }}" class="btn btn-primary">Kembali ke Daftar</a>
        </div>
    </div>
</div>

@endsection