@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Pilih Metode Pembayaran</h1>
        <p class="text-sm text-gray-600 mb-6">
            Pilih metode pembayaran untuk booking berikut. Unggah bukti pembayaran (screenshot transfer/QRIS) agar owner dapat mengonfirmasi.
        </p>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 mb-6 p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-2">Ringkasan Booking</h2>
            <p class="text-sm text-gray-600 mb-1">
                Playground: <a href="{{ route('playgrounds.show', $booking->playground) }}" class="text-indigo-600 hover:text-indigo-800">{{ $booking->playground->name }}</a>
            </p>
            <div class="text-sm text-gray-600 space-y-1">
                <p>Tanggal: {{ $booking->booking_date->format('d/m/Y') }}</p>
                <p>Jam: {{ \Illuminate\Support\Str::of($booking->start_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($booking->end_time)->limit(5,'') }}</p>
                <p>Total: <strong>Rp {{ number_format($booking->total_price,0,',','.') }}</strong></p>
                <p>Status: <strong class="capitalize">{{ str_replace('_', ' ', $booking->payment_status ?? 'pending') }}</strong></p>
            </div>
        </div>

        @if(!$booking->payment_method)
            <form method="POST" action="{{ route('customer.bookings.payment.store', $booking) }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6">
                @csrf
                <div class="mb-6">
                    <span class="block text-sm font-medium text-gray-700 mb-2">Pilih Metode Pembayaran</span>
                    <div class="space-y-3">
                        @if($ownerPayment->hasQris())
                            <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                                <input type="radio" name="payment_method" value="qris" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" {{ old('payment_method') === 'qris' ? 'checked' : '' }}>
                                <span class="text-sm text-gray-700 font-medium">QRIS</span>
                            </label>
                        @endif
                        @if($ownerPayment->hasBank())
                            <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                                <input type="radio" name="payment_method" value="bank" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" {{ old('payment_method') === 'bank' ? 'checked' : '' }}>
                                <span class="text-sm text-gray-700 font-medium">Transfer Bank</span>
                            </label>
                        @endif
                        @if($ownerPayment->hasEwallet())
                            <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                                <input type="radio" name="payment_method" value="ewallet" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300" {{ old('payment_method') === 'ewallet' ? 'checked' : '' }}>
                                <span class="text-sm text-gray-700 font-medium">E-Wallet (OVO, Dana, GoPay, ShopeePay)</span>
                            </label>
                        @endif
                    </div>
                    @error('payment_method')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div class="flex justify-end gap-3">
                    <a href="{{ route('customer.bookings.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Kembali ke Booking Saya</a>
                    <button type="submit" class="inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Lanjutkan & Lihat Instruksi Pembayaran</button>
                </div>
            </form>
        @elseif($booking->payment_status === \App\Models\Booking::PAYMENT_STATUS_WAITING_CONFIRMATION && $booking->payment_proof_path)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Menunggu Konfirmasi Owner</h2>
                <p class="text-sm text-gray-600 mb-4">
                    Bukti pembayaran Anda telah diunggah. Owner akan memverifikasi dan mengonfirmasi. Anda akan melihat status terbaru di halaman Booking Saya.
                </p>
                <p class="text-sm font-medium text-gray-700 mb-2">Bukti yang diunggah:</p>
                <img src="{{ Storage::url($booking->payment_proof_path) }}" alt="Bukti pembayaran" class="max-w-[280px] h-auto rounded-lg border border-gray-200" />
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <a href="{{ route('customer.bookings.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Ke Booking Saya</a>
                </div>
            </div>
        @else
            {{-- Metode sudah dipilih, wajib unggah bukti (termasuk jika status rejected - bayar ulang) --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 mb-6 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Instruksi Pembayaran</h2>
                @if($booking->payment_status === \App\Models\Booking::PAYMENT_STATUS_REJECTED && $booking->payment_rejected_reason)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                        <p class="text-sm font-bold text-red-800 mb-1">Pembayaran sebelumnya ditolak</p>
                        <p class="text-sm text-red-700">Alasan: {{ $booking->payment_rejected_reason }}</p>
                        <p class="text-xs text-red-600 mt-2">Silakan lakukan pembayaran ulang dan unggah bukti baru di bawah.</p>
                    </div>
                @endif
                <p class="text-sm text-gray-600 mb-4">
                    Lakukan pembayaran sesuai metode di bawah. Setelah transfer/scan, <strong>unggah bukti pembayaran (wajib)</strong> agar status berubah menjadi menunggu konfirmasi.
                </p>

                @if($booking->payment_method === \App\Models\Booking::PAYMENT_METHOD_QRIS && $ownerPayment->qris_image)
                    <div class="mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">Scan QRIS berikut:</p>
                        <img src="{{ Storage::url($ownerPayment->qris_image) }}" alt="QRIS" class="max-w-[220px] h-auto rounded-lg border border-gray-200" />
                    </div>
                @endif

                @if($booking->payment_method === \App\Models\Booking::PAYMENT_METHOD_BANK)
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-1">Transfer ke rekening berikut:</p>
                        <p class="text-sm text-gray-900"><strong>Bank:</strong> {{ $ownerPayment->bank_name }}</p>
                        <p class="text-sm text-gray-900 mt-1"><strong>Nomor Rekening:</strong> {{ $ownerPayment->bank_account_number }}</p>
                        <p class="text-sm text-gray-900 mt-1"><strong>Atas Nama:</strong> {{ $ownerPayment->bank_account_holder }}</p>
                    </div>
                @endif

                @if($booking->payment_method === \App\Models\Booking::PAYMENT_METHOD_EWALLET && $ownerPayment->ewallet_phone)
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-4">
                        <p class="text-sm font-medium text-gray-700 mb-1">Nomor telepon untuk OVO, Dana, GoPay, ShopeePay:</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $ownerPayment->ewallet_phone }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-2">Unggah Bukti Pembayaran (wajib)</h2>
                <p class="text-sm text-gray-600 mb-4">
                    Upload screenshot bukti transfer atau QRIS. Tanpa bukti, booking tidak akan masuk ke daftar konfirmasi owner.
                </p>
                <form method="POST" action="{{ route('customer.bookings.payment-proof.store', $booking) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2" for="payment_proof">File gambar bukti pembayaran</label>
                        <input id="payment_proof" type="file" name="payment_proof" class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded-md file:border-0
                            file:text-sm file:font-semibold
                            file:bg-indigo-50 file:text-indigo-700
                            hover:file:bg-indigo-100" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" required />
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF, WebP. Maks. 5 MB.</p>
                        @error('payment_proof')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="flex justify-end gap-3">
                        <a href="{{ route('customer.bookings.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Kembali ke Booking Saya</a>
                        <button type="submit" class="inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Kirim Bukti & Menunggu Konfirmasi</button>
                    </div>
                </form>
            </div>
        @endif
    </div>
@endsection
