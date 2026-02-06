@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Admin Dashboard</h1>
            <p class="text-sm text-gray-600">
                Ringkasan data Playground Booking App.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200 p-6 flex flex-col items-center justify-center text-center">
                <div class="text-sm font-medium text-gray-500 mb-1">Total User</div>
                <div class="text-3xl font-bold text-gray-900">{{ $usersCount }}</div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200 p-6 flex flex-col items-center justify-center text-center">
                <div class="text-sm font-medium text-gray-500 mb-1">Total Playground</div>
                <div class="text-3xl font-bold text-gray-900">{{ $playgroundsCount }}</div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200 p-6 flex flex-col items-center justify-center text-center">
                <div class="text-sm font-medium text-gray-500 mb-1">Total Booking</div>
                <div class="text-3xl font-bold text-gray-900">{{ $bookingsCount }}</div>
            </div>
        </div>
    </div>
@endsection

