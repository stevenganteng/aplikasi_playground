@extends('layouts.app')

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Pengaturan Pembayaran</h1>
        <p class="text-sm text-gray-600 mb-6">
            Isi data pembayaran Anda. Minimal satu metode harus lengkap agar playground Anda dapat menerima booking.
        </p>

        <form method="POST" action="{{ route('owner.payments.update') }}" enctype="multipart/form-data" class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6">
            @csrf
            @method('PUT')

            <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">Transfer Bank</h2>
            <div class="space-y-4 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="bank_name">Nama Bank</label>
                    <input id="bank_name" type="text" name="bank_name" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('bank_name', $payment->bank_name) }}" placeholder="Contoh: BCA, BRI, Mandiri" />
                    @error('bank_name')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="bank_account_number">Nomor Rekening</label>
                    <input id="bank_account_number" type="text" name="bank_account_number" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('bank_account_number', $payment->bank_account_number) }}" placeholder="Hanya angka" />
                    @error('bank_account_number')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="bank_account_holder">Nama Pemilik Rekening</label>
                    <input id="bank_account_holder" type="text" name="bank_account_holder" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('bank_account_holder', $payment->bank_account_holder) }}" />
                    @error('bank_account_holder')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">E-Wallet (OVO, Dana, GoPay, ShopeePay)</h2>
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-1" for="ewallet_phone">Nomor Telepon untuk E-Wallet</label>
                <input id="ewallet_phone" type="text" name="ewallet_phone" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('ewallet_phone', $payment->ewallet_phone) }}" placeholder="Contoh: 08123456789" />
                @error('ewallet_phone')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-100">QRIS</h2>
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 mb-2" for="qris_image">Upload Gambar QRIS</label>
                <input id="qris_image" type="file" name="qris_image" class="block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-md file:border-0
                    file:text-sm file:font-semibold
                    file:bg-indigo-50 file:text-indigo-700
                    hover:file:bg-indigo-100" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" />
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF, WebP. Maks. 2 MB.</p>
                @if($payment->qris_image ?? null)
                    <div class="mt-4">
                        <p class="text-sm font-medium text-gray-700 mb-2">QRIS saat ini:</p>
                        <img src="{{ Storage::url($payment->qris_image) }}" alt="QRIS" class="max-w-[180px] h-auto rounded-lg border border-gray-200" />
                    </div>
                @endif
                @error('qris_image')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('owner.playgrounds.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Kembali</a>
                <button type="submit" class="inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Simpan Pengaturan Pembayaran</button>
            </div>
        </form>
    </div>
@endsection
