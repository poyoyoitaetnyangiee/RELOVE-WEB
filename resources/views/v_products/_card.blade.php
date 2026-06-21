@php
    $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
    if (!is_array($images) || count($images) === 0) {
        $images = [];
    }

    $firstImage = $images[0] ?? null;

    if (!$firstImage) {
        $imageUrl = 'https://via.placeholder.com/600x600?text=' . urlencode($product->name);
    } elseif (str_starts_with($firstImage, 'http')) {
        $imageUrl = $firstImage;
    } else {
        $imageUrl = asset('storage/' . $firstImage);
    }

    $discountPercent = $product->original_price && $product->original_price > $product->price
        ? round((($product->original_price - $product->price) / $product->original_price) * 100)
        : 0;
@endphp

<a href="{{ route('products.show', $product) }}" class="plv-card">
    <div class="plv-card-img-wrap">
        <img src="{{ $imageUrl }}" alt="{{ $product->name }}" loading="lazy"
             onerror="this.src='https://via.placeholder.com/600x600?text={{ urlencode($product->name) }}'">
        @if($discountPercent > 0)
            <span class="card-disc-badge">Diskon {{ $discountPercent }}%</span>
        @endif
    </div>
    <div class="plv-card-body">
        @if($product->brand)
            <span class="card-brand">{{ $product->brand }}</span>
        @endif
        <p class="card-name">{{ Str::limit($product->name, 45) }}</p>
        <p class="card-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        @if($product->original_price && $product->original_price > $product->price)
            <p class="card-orig">Rp {{ number_format($product->original_price, 0, ',', '.') }}</p>
        @endif
    </div>
</a>