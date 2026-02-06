@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Booking Playground</h1>
        <p class="text-sm text-gray-600 mb-6">
            Pilih tanggal dan jam booking untuk <strong>{{ $playground->name }}</strong>.
        </p>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 mb-6 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Ringkasan</h2>
            <p class="text-sm text-gray-600 mb-1">{{ $playground->address }}</p>
            <div class="text-sm text-gray-600">
                <p>Harga: <strong>Rp {{ number_format($playground->price_per_hour,0,',','.') }} / jam</strong></p>
                <p>Jam operasional: {{ \Illuminate\Support\Str::of($playground->open_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($playground->close_time)->limit(5,'') }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('customer.playgrounds.book.store', $playground) }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6">
            @csrf

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="booking_date">Tanggal Booking</label>
                    <input id="booking_date" type="date" name="booking_date" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('booking_date') }}" required />
                    @error('booking_date')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="start_time">Jam Mulai</label>
                        <input id="start_time" type="time" name="start_time" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('start_time') }}" required />
                        @error('start_time')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1" for="end_time">Jam Selesai</label>
                        <input id="end_time" type="time" name="end_time" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('end_time') }}" required />
                        @error('end_time')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-between gap-3">
                <a href="{{ route('playgrounds.show', $playground) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Kembali</a>
                <button type="submit" class="inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Konfirmasi Booking</button>
            </div>
        </form>
    </div>
@endsection

