@extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <section class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                @if($playground->image)
                    <div class="w-full h-80 bg-gray-200">
                        <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" class="w-full h-full object-cover" />
                    </div>
                @endif
                
                <div class="p-6">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $playground->name }}</h1>
                    <div class="flex items-center text-gray-500 mb-6 text-sm">
                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ $playground->address }}
                    </div>

                    <div class="flex flex-wrap gap-2 mb-8">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            Rp {{ number_format($playground->price_per_hour,0,',','.') }} / jam
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ \Illuminate\Support\Str::of($playground->open_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($playground->close_time)->limit(5,'') }}
                        </span>
                        @if($playground->type)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                                {{ $playground->type }}
                            </span>
                        @endif
                        @if($playground->is_featured)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Highlight
                            </span>
                        @endif
                        @php $avg = $playground->reviews->avg('rating'); @endphp
                        @if($avg)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                ⭐ {{ number_format($avg,1) }}
                            </span>
                        @endif
                    </div>

                    <div class="prose max-w-none mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-2">Deskripsi</h2>
                        <p class="text-gray-600 leading-relaxed">
                            {{ $playground->description ?: 'Belum ada deskripsi.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Review Pengunjung</h2>
                @if($playground->reviews->isEmpty())
                    <div class="text-center py-8 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                        <p class="text-gray-500 text-sm">Belum ada review.</p>
                    </div>
                @else
                    <ul class="space-y-4">
                        @foreach($playground->reviews as $review)
                            <li class="bg-gray-50 rounded-lg p-4 border border-gray-100">
                                <div class="flex justify-between items-center mb-2">
                                    <strong class="text-sm font-medium text-gray-900">{{ $review->user->name }}</strong>
                                    <div class="flex items-center text-yellow-500 text-sm">
                                        @for($i=0; $i<$review->rating; $i++)
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                @if($review->comment)
                                    <p class="text-gray-600 text-sm">{{ $review->comment }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif

                @auth
                    @if($canReview && auth()->user()->isCustomer())
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <h3 class="text-sm font-semibold text-gray-900 mb-4">Tulis Review</h3>
                            <form method="POST" action="{{ route('customer.playgrounds.reviews.store', $playground) }}" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                                    <select name="rating" class="block w-full max-w-[120px] rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        @for($i = 5; $i >= 1; $i--)
                                            <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                                        @endfor
                                    </select>
                                    @error('rating')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1" for="comment">Komentar (opsional)</label>
                                    <textarea id="comment" name="comment" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('comment') }}</textarea>
                                    @error('comment')
                                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Kirim Review
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </section>

        <aside class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Lokasi</h2>
                <div id="playground-map" class="w-full h-64 rounded-lg overflow-hidden border border-gray-200 bg-gray-50"></div>
                <p class="text-xs text-gray-500 mt-2">
                    Titik lokasi didasarkan pada koordinat latitude/longitude yang diisi owner.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-24">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Booking</h2>
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('customer.playgrounds.book', $playground) }}" class="w-full flex justify-center items-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                            Pilih Tanggal & Jam
                        </a>
                    @else
                        <p style="font-size:0.85rem;color:#6b7280;">Login sebagai customer untuk melakukan booking.</p>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="w-full flex justify-center items-center px-4 py-3 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">Login untuk Booking</a>
                @endauth
            </div>
        </aside>
    </div>
@endsection

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        #playground-map {
            isolation: isolate;
            z-index: 0;
            position: relative;
        }
        /* Fix Leaflet tiles breaking in Tailwind CSS */
        .leaflet-pane img, 
        .leaflet-tile, 
        .leaflet-marker-icon, 
        .leaflet-marker-shadow {
            max-width: none !important;
            max-height: none !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const container = document.getElementById('playground-map');
            if (container && !container._leaflet_id) {
                const lat = {{ $playground->latitude ?? 'null' }};
                const lng = {{ $playground->longitude ?? 'null' }};
                const map = L.map('playground-map').setView([lat || -2.5489, lng || 118.0149], lat && lng ? 14 : 5);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(map);

                // Fix map size invalidation
                setTimeout(() => {
                    map.invalidateSize();
                }, 100);

                if (lat && lng) {
                    const marker = L.marker([lat, lng]).addTo(map);
                    marker.bindPopup(`<strong>{{ $playground->name }}</strong><br>{{ $playground->address }}`);
                }
            }
        });
    </script>
@endpush

