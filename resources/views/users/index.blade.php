@extends('layouts.dashboard')

@section('content')
<div class="container-fluid p-4">
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Daftar Pengguna</h3>
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm rounded-md shadow hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i> Tambah Pengguna Baru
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
                        <th class="px-3 py-2 text-left">Nama</th>
                        <th class="px-3 py-2 text-left">Email</th>
                        <th class="px-3 py-2 text-left">Role</th>
                        <th class="w-48 px-3 py-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-b last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-800">
                            <td class="px-3 py-3 align-top">{{ $loop->iteration }}</td>
                            <td class="px-3 py-3 align-top">{{ $user->name }}</td>
                            <td class="px-3 py-3 align-top">{{ $user->email }}</td>
                            <td class="px-3 py-3 align-top">
                                @php
                                    $roleClass = 'bg-gray-200 text-gray-800';
                                    if($user->role == 'admin') $roleClass = 'bg-red-100 text-red-700';
                                    elseif($user->role == 'manager') $roleClass = 'bg-yellow-100 text-yellow-800';
                                    else $roleClass = 'bg-blue-100 text-blue-700';
                                @endphp
                                <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full {{ $roleClass }}">{{ ucfirst($user->role) }}</span>
                            </td>
                            <td class="px-3 py-3 align-top text-right">
                                 <div class="inline-flex items-center justify-end space-x-2">
                                    {{-- <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center px-3 py-1.5 bg-yellow-50 text-yellow-800 rounded-md text-sm hover:bg-yellow-100">Edit</a>--}}
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin?')" class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white rounded-md text-sm hover:bg-red-700">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-gray-500">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection