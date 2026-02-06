@extends('layouts.app')

@section('content')
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Dashboard</h1>
        <p class="text-gray-600 mb-6">
            Selamat datang kembali di Playground Booking App.
        </p>

        @if(auth()->user()->isCustomer())
            <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-r-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-indigo-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-indigo-700">
                            Anda login sebagai <strong>customer</strong>. Mulai dengan mencari playground di
                            <a href="{{ route('home') }}" class="font-medium underline hover:text-indigo-600">dashboard publik</a> atau kelola
                            <a href="{{ route('customer.bookings.index') }}" class="font-medium underline hover:text-indigo-600">booking Anda</a>.
                        </p>
                    </div>
                </div>
            </div>
        @elseif(auth()->user()->isOwner())
            <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-r-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-indigo-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-indigo-700">
                            Anda login sebagai <strong>owner playground</strong>. Kelola
                            <a href="{{ route('owner.playgrounds.index') }}" class="font-medium underline hover:text-indigo-600">playground milik Anda</a>
                            dan pantau
                            <a href="{{ route('owner.bookings.index') }}" class="font-medium underline hover:text-indigo-600">booking yang masuk</a>.
                        </p>
                    </div>
                </div>
            </div>
        @elseif(auth()->user()->isSuperadmin())
            <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-r-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-indigo-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-indigo-700">
                            Anda login sebagai <strong>Superadmin</strong>. Buka
                            <a href="{{ route('superadmin.dashboard') }}" class="font-medium underline hover:text-indigo-600">dashboard Superadmin</a>
                            untuk mengelola playground, log aktivitas, dan data terhapus.
                        </p>
                    </div>
                </div>
            </div>
        @elseif(auth()->user()->isAdmin())
            <div class="bg-indigo-50 border-l-4 border-indigo-500 p-4 rounded-r-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-indigo-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-indigo-700">
                            Anda login sebagai <strong>admin</strong>. Buka
                            <a href="{{ route('admin.dashboard') }}" class="font-medium underline hover:text-indigo-600">dashboard admin</a>
                            untuk mengelola user, playground, dan booking.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

