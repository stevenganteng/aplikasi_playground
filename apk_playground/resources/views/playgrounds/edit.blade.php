@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Edit Playground</h1>
        <p class="text-sm text-gray-600 mb-6">
            Perbarui informasi playground Anda. Sesuaikan juga lokasi playground langsung dari peta jika diperlukan.
        </p>

        <form id="edit-playground-form" method="POST" action="{{ route('owner.playgrounds.update', $playground) }}" class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 p-6" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('playgrounds._form', ['playground' => $playground])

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
        </form>

        <div class="mt-8 flex justify-between gap-3">
            <a href="{{ route('owner.playgrounds.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Kembali</a>
            <div class="flex gap-3">
                <form method="POST" action="{{ route('owner.playgrounds.destroy', $playground) }}" class="inline" onsubmit="return confirm('Hapus playground ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex justify-center items-center px-4 py-2 border border-red-300 shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">Hapus</button>
                </form>
                <button type="submit" form="edit-playground-form" class="inline-flex justify-center items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Update</button>
            </div>
        </div>
    </div>
@endsection

@include('playgrounds._map_scripts')
