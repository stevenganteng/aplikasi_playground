@php
    /** @var \App\Models\Playground $playground */
    $imgClass = $imgClass ?? 'w-20 h-14 object-cover rounded-md border border-gray-200';
@endphp
@if($playground->image ?? null)
    <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" class="{{ $imgClass }}" />
@else
    <div class="w-20 h-14 bg-gray-200 rounded-md flex items-center justify-center text-xs text-gray-500 border border-gray-200">
        —
    </div>
@endif
