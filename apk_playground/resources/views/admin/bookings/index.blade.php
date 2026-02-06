@extends('layouts.app')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Semua Booking</h1>
            <p class="text-sm text-gray-500">Monitoring seluruh booking. Konfirmasi pembayaran jika customer sudah transfer.</p>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Playground</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode / Status Bayar</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bukti</th>
                        <th scope="col" class="relative px-6 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $booking->playground->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $booking->user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $booking->booking_date->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Illuminate\Support\Str::of($booking->start_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($booking->end_time)->limit(5,'') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">Rp {{ number_format($booking->total_price,0,',','.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">{{ str_replace('_', ' ', $booking->status) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-xs">
                                @if($booking->payment_method)
                                    <div class="font-medium text-gray-900">
                                        @switch($booking->payment_method)
                                            @case(\App\Models\Booking::PAYMENT_METHOD_BANK) Transfer Bank @break
                                            @case(\App\Models\Booking::PAYMENT_METHOD_QRIS) QRIS @break
                                            @case(\App\Models\Booking::PAYMENT_METHOD_EWALLET) E-Wallet @break
                                            @default {{ $booking->payment_method }}
                                        @endswitch
                                    </div>
                                    <div class="{{ $booking->payment_status === 'rejected' ? 'text-red-600' : 'text-gray-500' }} capitalize">
                                        {{ str_replace('_', ' ', $booking->payment_status ?? 'pending') }}
                                    </div>
                                @else
                                    <span class="text-gray-400">Belum dipilih</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @if($booking->payment_proof_path ?? null)
                                    <a href="{{ Storage::url($booking->payment_proof_path) }}" target="_blank" rel="noopener" class="text-indigo-600 hover:text-indigo-900 hover:underline">Lihat bukti</a>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if(($booking->payment_status ?? '') === 'waiting_confirmation')
                                    <div class="flex flex-col gap-2 items-end">
                                        <form method="POST" action="{{ route('admin.bookings.update-status', $booking) }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="payment_status" value="paid" />
                                            <input type="hidden" name="status" value="confirmed" />
                                            <button type="submit" class="inline-flex items-center px-3 py-1 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                                Konfirmasi
                                            </button>
                                        </form>
                                        <button type="button" class="inline-flex items-center px-3 py-1 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150"
                                            data-reject-url="{{ route('admin.bookings.reject-payment', $booking) }}"
                                            data-reject-trigger>
                                            Reject
                                        </button>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.bookings.update-status', $booking) }}" class="flex items-center justify-end gap-2">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="block w-32 pl-3 pr-10 py-1 text-xs border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                            @foreach(['pending','confirmed','canceled'] as $s)
                                                <option value="{{ $s }}" {{ $booking->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="inline-flex items-center px-3 py-1 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                                            Update
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">Belum ada booking.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $bookings->links() }}
        </div>
    </div>

    <!-- Modal -->
    <div id="reject-modal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" id="reject-modal-backdrop"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Tolak Pembayaran</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 mb-4">Alasan penolakan wajib diisi.</p>
                                <form id="reject-form" method="POST" action="">
                                    @csrf
                                    <div>
                                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Alasan penolakan</label>
                                        <div class="mt-1">
                                            <textarea id="rejection_reason" name="rejection_reason" rows="3" class="shadow-sm focus:ring-red-500 focus:border-red-500 block w-full sm:text-sm border-gray-300 rounded-md" placeholder="Contoh: Nominal kurang, Bukti tidak jelas, Salah metode" required maxlength="500"></textarea>
                                        </div>
                                    </div>
                                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                            Simpan & Tolak
                                        </button>
                                        <button type="button" id="reject-modal-cancel" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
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
    var modal = document.getElementById('reject-modal');
    var form = document.getElementById('reject-form');
    var reasonInput = document.getElementById('rejection_reason');
    var cancelBtn = document.getElementById('reject-modal-cancel');
    var backdrop = document.getElementById('reject-modal-backdrop');

    function openModal() {
        modal.classList.remove('hidden');
    }

    function closeModal() {
        modal.classList.add('hidden');
    }

    document.querySelectorAll('[data-reject-trigger]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            form.action = this.getAttribute('data-reject-url');
            reasonInput.value = '';
            openModal();
        });
    });

    cancelBtn.addEventListener('click', closeModal);
    
    // Close when clicking the backdrop
    if (backdrop) {
        backdrop.addEventListener('click', closeModal);
    }
    
    // Also close if clicking the wrapper (in case backdrop doesn't cover for some reason)
    modal.addEventListener('click', function(e) { 
        if (e.target === modal) closeModal(); 
    });

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
});
</script>
@endpush

