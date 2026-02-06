@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold mb-2">Soft Delete</h1>
        <p class="text-sm text-gray-500 mb-6">
            Kelola seluruh data yang di-soft delete dari satu tempat. Pilih kategori di bawah.
        </p>

        <div class="grid gap-4">
            <a href="{{ route('superadmin.playgrounds.trashed') }}" class="block p-5 bg-white shadow-sm rounded-lg border border-gray-200 hover:border-indigo-500 transition-colors duration-200">
                <h2 class="text-lg font-semibold mb-1">Soft Delete Playground</h2>
                <p class="text-sm text-gray-500">Lihat dan pulihkan playground yang dihapus oleh Superadmin.</p>
            </a>
            <a href="{{ route('superadmin.users.trashed') }}" class="block p-5 bg-white shadow-sm rounded-lg border border-gray-200 hover:border-indigo-500 transition-colors duration-200">
                <h2 class="text-lg font-semibold mb-1">Soft Delete User</h2>
                <p class="text-sm text-gray-500">Lihat dan pulihkan user yang dihapus oleh Superadmin.</p>
            </a>
        </div>

        <div class="mt-4">
            <a href="{{ route('playgrounds.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Kembali ke Daftar Playground
            </a>
        </div>
    </div>
@endsection
