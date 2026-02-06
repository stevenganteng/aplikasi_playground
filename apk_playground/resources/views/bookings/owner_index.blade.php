@extends('layouts.app')

@section('content')
    <div class="sm:flex sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Booking Masuk</h1>
            <p class="mt-1 text-sm text-gray-600">Daftar booking untuk playground yang Anda kelola. Verifikasi bukti pembayaran lalu Konfirmasi atau Reject.</p>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Detail Booking</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal & Jam</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode / Status Bayar</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bukti</th>
                        <th scope="col" class="relative px-6 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $booking->playground->name }}</div>
                                <div class="text-xs text-gray-500">{{ $booking->playground->address }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $booking->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $booking->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>{{ $booking->booking_date->format('d/m/Y') }}</div>
                                <div>{{ \Illuminate\Support\Str::of($booking->start_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($booking->end_time)->limit(5,'') }}</div>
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($booking->payment_method)
                                    <div class="font-medium text-gray-900">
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
                                    @php
                                        $paymentStatusColors = [
                                            'paid' => 'text-green-600',
                                            'waiting_confirmation' => 'text-yellow-600',
                                            'rejected' => 'text-red-600',
                                        ];
                                    @endphp
                                    <div class="text-xs {{ $paymentStatusColors[$booking->payment_status] ?? 'text-gray-500' }} capitalize">
                                        {{ str_replace('_', ' ', $booking->payment_status ?? 'pending') }}
                                    </div>
                                @else
                                    <span class="text-gray-400 italic">Belum pilih metode</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($booking->payment_proof_path)
                                    <a href="{{ Storage::url($booking->payment_proof_path) }}" target="_blank" rel="noopener" class="text-indigo-600 hover:text-indigo-900 hover:underline">Lihat bukti</a>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if($booking->payment_status === 'waiting_confirmation')
                                    <div class="flex flex-col space-y-2 items-end">
                                        <form method="POST" action="{{ route('owner.bookings.update-status', $booking) }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="payment_status" value="paid" />
                                            <input type="hidden" name="status" value="confirmed" />
                                            <button type="submit" class="text-white bg-green-600 hover:bg-green-700 px-3 py-1 rounded-md text-xs shadow-sm transition-colors">
                                                Konfirmasi
                                            </button>
                                        </form>
                                        <button type="button" class="text-white bg-red-600 hover:bg-red-700 px-3 py-1 rounded-md text-xs shadow-sm transition-colors" data-reject-url="{{ route('owner.bookings.reject-payment', $booking) }}" data-reject-trigger>
                                            Reject
                                        </button>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('owner.bookings.update-status', $booking) }}" class="flex items-center justify-end space-x-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="block w-24 pl-3 pr-10 py-1 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-xs rounded-md">
                                            @foreach(['pending','confirmed','canceled'] as $s)
                                                <option value="{{ $s }}" {{ $booking->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="text-indigo-600 hover:text-indigo-900 font-medium">Update</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                Belum ada booking masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bookings->hasPages())
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Reject: wajib isi alasan --}}
    <div id="reject-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <!-- Heroicon name: outline/exclamation -->
                            <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Tolak Pembayaran</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Alasan penolakan wajib diisi agar customer mengetahui penyebab ditolak.</p>
                                <form id="reject-form" method="POST" action="" class="mt-4">
                                    @csrf
                                    <div>
                                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Alasan penolakan</label>
                                        <div class="mt-1">
                                            <textarea id="rejection_reason" name="rejection_reason" rows="3" class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Contoh: Nominal kurang, Bukti tidak jelas, Salah metode" required maxlength="500"></textarea>
                                        </div>
                                        @error('rejection_reason')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div class="mt-5 sm:mt-6 sm:grid sm:grid-cols-2 sm:gap-3 sm:grid-flow-row-dense">
                                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:col-start-2 sm:text-sm">
                                            Simpan & Tolak
                                        </button>
                                        <button type="button" id="reject-modal-cancel" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:col-start-1 sm:text-sm">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('reject-modal');
    const form = document.getElementById('reject-form');
    const reasonInput = document.getElementById('rejection_reason');
    const cancelBtn = document.getElementById('reject-modal-cancel');

    document.querySelectorAll('[data-reject-trigger]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            form.action = this.getAttribute('data-reject-url');
            reasonInput.value = '';
            modal.style.display = 'flex';
        });
    });

    cancelBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) modal.style.display = 'none';
    });
});
</script>
@endpush
