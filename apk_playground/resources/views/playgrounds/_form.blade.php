@php
    /** @var \App\Models\Playground|null $playground */
@endphp

<div class="space-y-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="image">Gambar Playground (wajib)</label>
        <input id="image" type="file" name="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" {{ !isset($playground) || !$playground->image ? 'required' : '' }} />
        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF, WebP. Maks. 4 MB.</p>
        @if(isset($playground) && $playground->image)
            <div class="mt-2">
                <p class="text-sm text-gray-600 mb-1">Gambar saat ini:</p>
                <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" class="max-w-[200px] h-auto rounded-lg border border-gray-200" />
            </div>
        @endif
        @error('image')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="name">Nama Playground</label>
        <input id="name" type="text" name="name" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('name', $playground->name ?? '') }}" required />
        @error('name')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('description', $playground->description ?? '') }}</textarea>
        @error('description')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="address">Alamat Lengkap</label>
        <textarea id="address" name="address" rows="2" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required>{{ old('address', $playground->address ?? '') }}</textarea>
        @error('address')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="latitude">Latitude (otomatis dari peta)</label>
            <input id="latitude" type="number" step="0.0000001" name="latitude" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50" value="{{ old('latitude', $playground->latitude ?? '') }}" readonly />
            @error('latitude')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="longitude">Longitude (otomatis dari peta)</label>
            <input id="longitude" type="number" step="0.0000001" name="longitude" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm bg-gray-50" value="{{ old('longitude', $playground->longitude ?? '') }}" readonly />
            @error('longitude')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="price_per_hour">Harga per Jam (Rp)</label>
            <input id="price_per_hour" type="number" min="0" name="price_per_hour" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ old('price_per_hour', $playground->price_per_hour ?? '') }}" required />
            @error('price_per_hour')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="open_time">Jam Buka</label>
            @php
                $openTimeVal = old('open_time', $playground->open_time ?? '');
                if (strlen((string)$openTimeVal) > 5) {
                    $openTimeVal = \Carbon\Carbon::parse($openTimeVal)->format('H:i');
                }
            @endphp
            <input id="open_time" type="time" name="open_time" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ $openTimeVal }}" required />
            @error('open_time')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1" for="close_time">Jam Tutup</label>
            @php
                $closeTimeVal = old('close_time', $playground->close_time ?? '');
                if (strlen((string)$closeTimeVal) > 5) {
                    $closeTimeVal = \Carbon\Carbon::parse($closeTimeVal)->format('H:i');
                }
            @endphp
            <input id="close_time" type="time" name="close_time" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" value="{{ $closeTimeVal }}" required />
            @error('close_time')
                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1" for="type">Jenis Playground</label>
        <input id="type" type="text" name="type" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Indoor, Outdoor, Toddler, dll." value="{{ old('type', $playground->type ?? '') }}" />
        @error('type')
            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="flex items-center">
        <input id="is_featured" type="checkbox" name="is_featured" value="1" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" {{ old('is_featured', $playground->is_featured ?? false) ? 'checked' : '' }} />
        <label for="is_featured" class="ml-2 block text-sm text-gray-900">Jadikan playground highlight</label>
    </div>
</div>

