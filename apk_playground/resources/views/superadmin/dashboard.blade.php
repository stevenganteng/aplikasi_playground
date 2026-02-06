@extends('layouts.app')

@section('content')
    <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200 p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Dashboard Superadmin</h1>
        <p class="text-sm text-gray-500 mb-6">
            Anda login sebagai <strong class="font-semibold text-gray-900">Superadmin</strong>. Anda dapat mengelola playground seperti Owner, tetapi tidak dapat mengakses Pengaturan Pembayaran.
        </p>
        <ul class="flex flex-col gap-3 list-none p-0 m-0">
            <li><a href="{{ route('owner.playgrounds.index') }}" class="text-indigo-600 hover:text-indigo-900 hover:underline">Playground Saya</a> — <span class="text-gray-500">Kelola playground</span></li>
            <li><a href="{{ route('owner.bookings.index') }}" class="text-indigo-600 hover:text-indigo-900 hover:underline">Booking Masuk</a> — <span class="text-gray-500">Lihat dan konfirmasi booking</span></li>
            <li><a href="{{ route('superadmin.activity-logs.index') }}" class="text-indigo-600 hover:text-indigo-900 hover:underline">Log Aktivitas</a> — <span class="text-gray-500">Riwayat aksi Superadmin</span></li>
            <li><a href="{{ route('superadmin.playgrounds.trashed') }}" class="text-indigo-600 hover:text-indigo-900 hover:underline">Playground Terhapus</a> — <span class="text-gray-500">Lihat dan pulihkan data soft-deleted</span></li>
        </ul>
    </div>
@endsection
