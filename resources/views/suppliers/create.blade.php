@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tambah Supplier Baru</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('suppliers.store') }}" method="POST">
                @csrf

                {{-- Tampilkan Error Validasi --}}
                @if ($errors->any())
                    <div class="text-red-600 text-sm mt-1">
                        <strong>Oopps, Something wrong:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-4">
                    <label for="name" class="block mb-2 text-sm font-medium">Nama Supplier</label>
                    <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" value="{{ old('name') }}" required>
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="phone" class="block mb-2 text-sm font-medium">Kontak</label>
                    <input type="text" name="phone" id="phone" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" value="{{ old('phone') }}">
                    @error('contact') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="address" class="block mb-2 text-sm font-medium">Alamat</label>
                    <textarea name="address" id="address" rows="4" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">{{ old('address') }}</textarea>
                    @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm">
                Simpan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection