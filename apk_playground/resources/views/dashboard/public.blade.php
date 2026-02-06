@extends('layouts.app')

@section('content')
    <div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Daftar Playground</h1>
        <p class="text-sm text-gray-600 mb-6">
            Playground yang tersedia. Klik Detail untuk informasi lengkap.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($playgrounds as $playground)
                <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200 flex flex-col p-4 hover:shadow-md transition-shadow duration-200">
                    @if($playground->image)
                        <a href="{{ route('playgrounds.show', $playground) }}" class="block w-full h-48 bg-gray-200 rounded-lg overflow-hidden mb-4 relative group">
                            <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                        </a>
                    @endif
                    <div class="mb-2">
                        <h3 class="text-lg font-semibold text-gray-900 line-clamp-1">
                            <a href="{{ route('playgrounds.show', $playground) }}" class="hover:text-indigo-600 transition-colors">
                                {{ $playground->name }}
                            </a>
                        </h3>
                        <p class="text-sm text-gray-500 line-clamp-2">{{ $playground->address }}</p>
                    </div>
                    <p class="text-sm font-medium text-gray-900 mb-4">
                        Rp {{ number_format($playground->price_per_hour, 0, ',', '.') }} / jam
                    </p>
                    <div class="mt-auto flex gap-2">
                        <a href="{{ route('playgrounds.show', $playground) }}" class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">Detail</a>
                        @auth
                            @if(auth()->user()->isCustomer())
                                <a href="{{ route('customer.playgrounds.book', $playground) }}" class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">Booking</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="flex-1 inline-flex justify-center items-center px-3 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">Login untuk Booking</a>
                        @endauth
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">Belum ada playground.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $playgrounds->links() }}
        </div>
    </div>
@endsection
