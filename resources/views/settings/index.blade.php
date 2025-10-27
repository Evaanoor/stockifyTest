@extends('layouts.dashborad') 

@section('content')
<div class="container-fluid p-4">

    {{-- Tampilkan pesan sukses/error --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Settings</h3>
        </div>
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            <div class="card-body">
                {{-- Input Nama Aplikasi --}}
                <div class="mb-4">
                    <label for="app_name" class="block mb-2 text-sm font-medium">Nama Aplikasi</label>
                    <input type="text" name="app_name" id="app_name" 
                           class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5" 
                           value="{{ old('app_name', $appName) }}" {{-- Tampilkan nama saat ini --}}
                           required>
                    @error('app_name') <span class="text-danger">{{ $message }}</span> @enderror
                    <small class="text-muted">Nama ini akan tampil di judul halaman dan tempat lain.</small>
                </div>
            </div>
            <div class="card-footer text-right">
                <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
@endsection