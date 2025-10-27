@extends('layouts.dashboard') 

@section('content')
<div class="container-fluid p-4">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Daftar Supplier</h3>
            <a href="{{ route('suppliers.create') }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded-md shadow hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i> Tambah Supplier Baru
            </a>
        </div>
        <div class="p-4 overflow-x-auto">
            @if (session('success'))
                <div class="mb-4 px-4 py-2 bg-green-50 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <table class="w-full table-auto text-sm text-gray-700 dark:text-gray-200">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-900 text-gray-600 dark:text-gray-300">
                        <th class="w-12 px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Nama Supplier</th>
                        <th class="px-3 py-2 text-left">Kontak</th>
                        <th class="px-3 py-2 text-left">Alamat</th>
                        <th class="w-48 px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3 align-top">{{ $loop->iteration }}</td>
                            <td class="px-3 py-3 align-top">{{ $supplier->name }}</td>
                            <td class="px-3 py-3 align-top">{{ $supplier->contact }}</td>
                            <td class="px-3 py-3 align-top">{{ $supplier->address }}</td>
                            <td class="px-3 py-3 align-top text-right">
                                <div class="inline-flex items-center justify-end space-x-2">
                                    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="inline-flex items-center px-3 py-1.5 bg-yellow-50 text-yellow-800 rounded-md text-sm hover:bg-yellow-100">Edit</a>
                                    <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin?')" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-gray-500">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection