@props(['title', 'date', 'location', 'price', 'image', 'href'])

@php
    // Safe image URL handling
    if ($image && filter_var($image, FILTER_VALIDATE_URL)) {
        $imageUrl = $image;
    } else {
        $imageName = (!empty($image) && file_exists(public_path('storage/' . $image))) ? $image : 'konser.jpg';
        $imageUrl = asset('storage/' . $imageName);
    }
@endphp

<a href="{{ $href }}" class="card bg-base-100 shadow-md hover:shadow-xl transition-shadow duration-300 group">
    <figure class="overflow-hidden">
        <img src="{{ $imageUrl }}" alt="{{ $title }}"
             class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" />
    </figure>
    <div class="card-body p-4">
        <h3 class="card-title text-base line-clamp-2">{{ $title }}</h3>

        <div class="flex items-center gap-2 text-sm text-gray-500 mt-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>{{ \Carbon\Carbon::parse($date)->format('d M Y, H:i') }}</span>
        </div>

        <div class="flex items-center gap-2 text-sm text-gray-500">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="truncate">{{ $location }}</span>
        </div>

        <div class="card-actions justify-end mt-3">
            <span class="text-lg font-bold text-primary">
                Rp {{ number_format($price, 0, ',', '.') }}
            </span>
        </div>
    </div>
</a>
