@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Edit Supplier: {{ $supplier->name }}</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Method PUT untuk update --}}

                <div class="mb-4">
                    <label for="name" class="block mb-2 text-sm font-medium">Nama Supplier</label>
                    <input type="text" name="name" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" value="{{ old('name', $supplier->name) }}" required>
                    @error('name') <span class="text-red-600 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="phone" class="block mb-2 text-sm font-medium">Kontak</label>
                    <input type="text" name="phone" id="phone" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" value="{{ old('phone', $supplier->phone) }}">
                    @error('phone') <span class="text-red-600 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="address" class="block mb-2 text-sm font-medium">Alamat</label>
                    <textarea name="address" id="address" rows="4" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5">{{ old('address', $supplier->address) }}</textarea>
                    @error('address') <span class="text-red-600 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-md text-sm">   
                Update
                </button>
            </form>
        </div>
    </div>
</div>
@endsection