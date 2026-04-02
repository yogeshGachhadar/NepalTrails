<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>
    <link rel="stylesheet" href="{{ asset('css/utility.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
    <!-- font awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>

<!-- search results section -->
<section id="packages" class="featured-packages py-4">
    <!-- Back to Landing Page button -->
    <div class="back-btn-container">
        <a href="{{ url('/') }}" class="back-home-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to Landing Page
        </a>
    </div>

    <h2>Search Results</h2>
    <p class="subtitle">
        @if($packages->isEmpty())
            No packages found. Try adjusting your filters.
        @else
            We found {{ $packages->count() }} package(s) matching your filters
        @endif
    </p>

    <div class="package-grid">
        @foreach($packages as $package)
            @php
                $promo = $package->promos->where('expiry_date', '>=', now())->first();
            @endphp

            <div class="package-card">
                @if($package->image)
                    <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}">
                @else
                    <img src="{{ asset('images/default.jpg') }}" alt="No image">
                @endif

                {{-- Discount Badge --}}
                @if($promo)
                    <span class="discount-badge">
                        {{ $promo->discount_type === 'percent'
                            ? $promo->discount_value . '% OFF'
                            : 'Save NPR ' . number_format($promo->discount_value, 0) }}
                    </span>
                @endif

                <div class="card-body">
                    <h3>{{ $package->name }}</h3>
                    <p class="location">
                        <i class="fa-solid fa-location-dot"></i> {{ $package->location }}
                    </p>
                    <p class="duration">
                        <i class="fa-solid fa-clock"></i> {{ $package->duration ?? 'Duration not specified' }}
                    </p>

                    {{-- Price Display --}}
                    <p class="price">
                        @if($promo)
                            <span class="line-through">NPR {{ number_format($package->price, 0) }}</span>
                            @if($promo->discount_type === 'percent')
                                <span class="final-price">
                                    NPR {{ number_format($package->price - ($package->price * $promo->discount_value / 100), 0) }}
                                </span>
                            @else
                                <span class="final-price">
                                    NPR {{ number_format($package->price - $promo->discount_value, 0) }}
                                </span>
                            @endif
                        @else
                            From NPR {{ number_format($package->price, 0) }}
                        @endif
                    </p>

                    <a href="{{ route('packages.show', $package->id) }}" class="btn">View Details</a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<style>
.back-btn-container {
    text-align: left;
    margin-bottom: 10px;
}
.back-home-btn {
    text-decoration: none;
    font-size: 14px;
    padding: 6px 12px;
    border-radius: 4px;
    background-color: #2aa9a1;
    color: #fff;
    display: inline-block;
}
.discount-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #e63946;
    color: #fff;
    padding: 4px 8px;
    font-size: 12px;
    border-radius: 4px;
}
.line-through {
    text-decoration: line-through;
    color: #888;
    margin-right: 8px;
}
.final-price {
    font-weight: bold;
    color: #1ec6b6;
}
</style>

</body>
</html>
