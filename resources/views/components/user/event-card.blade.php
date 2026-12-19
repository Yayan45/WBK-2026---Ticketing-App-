@props(['title', 'date', 'location', 'price', 'image', 'href' => null])

@php
// Format Indonesian price
$formattedPrice = $price ? 'Rp ' . number_format($price, 0, ',', '.') : 'Harga tidak tersedia';

$formattedDate = $date
? \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('d F Y, H:i')
: 'Tanggal tidak tersedia';

// Safe image URL: use external URL if provided, otherwise use asset (storage path)
$imageUrl = $image
? (filter_var($image, FILTER_VALIDATE_URL)
? $image
: asset('images/events/' . $image))
: asset('images/konser.jpeg');

@endphp

<a href="{{ $href ?? '#' }}" class="block">
    <div class="transition-shadow duration-300 shadow-sm card bg-base-100 h-96 hover:shadow-md">
        <div class="flex items-center justify-center h-48 overflow-hidden bg-gray-100 rounded-t-lg">
            <img 
                src="{{ $imageUrl }}" 
                alt="{{ $title }}" 
                class="object-contain max-w-full max-h-full"
            >
        </div>

        <div class="card-body">
            <h2 class="card-title">
                {{ $title }}
            </h2>

            <p class="text-sm text-gray-500">
                {{ $formattedDate }}
            </p>

            <p class="text-sm">
                📍 {{ $location }}
            </p>

            <p class="mt-2 text-lg font-bold">
                {{ $formattedPrice }}
            </p>

        </div>
    </div>
</a>