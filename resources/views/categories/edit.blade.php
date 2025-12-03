@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    <div class="card">
        <div class="card-header">
            {{-- Mengambil nama kategori yang sedang diedit --}}
            <h3 class="card-title">Edit Kategori: {{ $category->name }}</h3>
        </div>
        <div class="card-body">
            {{-- Form akan mengirim data ke method 'update' di CategoryController --}}
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Method PUT wajib untuk update --}}

                <div class="mb-4">
                    <label for="name" class="block mb-2 text-sm font-medium">Nama Kategori</label>
                    <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" value="{{ old('name', $category->name) }}" required>
                    @error('name') 
                        <span class="text-danger">{{ $message }}</span> 
                    @enderror
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </form>
        </div>
    </div>
</div>
@endsection