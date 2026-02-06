@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Booking Saya</h1>
        <p class="text-sm text-gray-600">Daftar semua booking playground yang Anda buat.</p>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Playground</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembayaran</th>
                        <th scope="col" class="relative px-6 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('playgrounds.show', $booking->playground) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                    {{ $booking->playground->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $booking->booking_date->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ \Illuminate\Support\Str::of($booking->start_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($booking->end_time)->limit(5,'') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                Rp {{ number_format($booking->total_price,0,',','.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-orange-100 text-orange-800',
                                        'confirmed' => 'bg-green-100 text-green-800',
                                        'canceled' => 'bg-red-100 text-red-800',
                                    ];
                                @endphp
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClasses[$booking->status] ?? 'bg-gray-100 text-gray-800' }} capitalize">
                                    {{ str_replace('_', ' ', $booking->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if(!$booking->payment_method)
                                    <span class="text-xs text-gray-400 italic">Belum dipilih</span>
                                @else
                                    <div class="text-xs text-gray-900">
                                        @switch($booking->payment_method)
                                            @case(\App\Models\Booking::PAYMENT_METHOD_BANK)
                                                Transfer Bank
                                                @break
                                            @case(\App\Models\Booking::PAYMENT_METHOD_QRIS)
                                                QRIS
                                                @break
                                            @case(\App\Models\Booking::PAYMENT_METHOD_EWALLET)
                                                E-Wallet
                                                @break
                                            @default
                                                {{ $booking->payment_method }}
                                        @endswitch
                                    </div>
                                    <div class="text-xs capitalize mt-1 {{ $booking->payment_status === 'rejected' ? 'text-red-600' : 'text-gray-500' }}">
                                        {{ str_replace('_', ' ', $booking->payment_status ?? 'pending') }}
                                    </div>
                                    @if($booking->payment_status === \App\Models\Booking::PAYMENT_STATUS_REJECTED && $booking->payment_rejected_reason)
                                        <div class="text-xs text-red-600 mt-1">Alasan: {{ $booking->payment_rejected_reason }}</div>
                                    @endif
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end items-center gap-2">
                                    @if(!in_array($booking->status, [\App\Models\Booking::STATUS_CANCELED, \App\Models\Booking::STATUS_CONFIRMED], true))
                                        <a href="{{ route('customer.bookings.payment', $booking) }}" class="text-indigo-600 hover:text-indigo-900 border border-indigo-200 hover:border-indigo-400 px-3 py-1 rounded-md text-xs transition-colors">
                                            @if($booking->payment_status === \App\Models\Booking::PAYMENT_STATUS_REJECTED)
                                                Bayar ulang
                                            @else
                                                {{ $booking->payment_method ? 'Lihat / Upload Bukti' : 'Pilih Metode Pembayaran' }}
                                            @endif
                                        </a>
                                    @endif

                                    @if($booking->status !== \App\Models\Booking::STATUS_CANCELED)
                                        <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking ini?');">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-900 border border-red-200 hover:border-red-400 px-3 py-1 rounded-md text-xs transition-colors bg-transparent cursor-pointer">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="h-10 w-10 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p>Belum ada booking.</p>
                                    <a href="{{ route('home') }}" class="mt-3 text-indigo-600 hover:text-indigo-500 font-medium text-sm">
                                        Cari Playground
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $bookings->links() }}
        </div>
    </div>
@endsection

