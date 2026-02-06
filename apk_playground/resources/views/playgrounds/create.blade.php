@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Tambah Playground</h1>
        <p class="text-sm text-gray-600 mb-6">
            Lengkapi informasi playground yang akan ditampilkan ke customer. Tentukan lokasi playground secara visual lewat peta.
        </p>

        <form method="POST" action="{{ route('owner.playgrounds.store') }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6" enctype="multipart/form-data">
            @csrf
            @include('playgrounds._form', ['playground' => null])

            <div class="mt-6 flex flex-col gap-2">
                <label class="block text-sm font-medium text-gray-700" for="location-search-input">Cari Lokasi / Search Address</label>
                <div class="flex gap-2 flex-wrap">
                    <input id="location-search-input" type="text" class="flex-1 min-w-[200px] rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Masukkan alamat atau nama tempat (mis. mall, taman kota, dst.)">
                    <button id="location-search-button" type="button" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Cari</button>
                </div>
                <p class="text-xs text-gray-500 mt-1">
                    Geser marker pada peta ke lokasi playground yang tepat. Koordinat latitude dan longitude akan terisi otomatis.
                </p>
                <div id="playground-location-map" class="w-full h-64 sm:h-80 rounded-xl border border-gray-200 mt-1 overflow-hidden relative z-0"></div>
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <a href="{{ route('owner.playgrounds.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Batal</a>
                <button type="submit" class="inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Simpan</button>
            </div>
        </form>
    </div>
@endsection

@include('playgrounds._map_scripts')
