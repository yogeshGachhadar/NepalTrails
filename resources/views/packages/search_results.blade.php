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
    <!-- Back to Homepage button at top left -->
    <div class="back-btn-container">
        <a href="{{ url('/home') }}" class="back-home-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to Homepage
        </a>
    </div>

    <h2>Search Results</h2>
    <p class="subtitle">
        @if($packages->isEmpty())
            No search filters applied. Please enter criteria to find packages.
        @else
            We found {{ $packages->count() }} package(s) matching your filters
        @endif
    </p>

    <!-- Message container -->
    <div id="message-container" class="toast-container"></div>

    {{-- <div class="package-grid">
        @forelse($packages as $package)
            @php
                $wishlistEntry = $wishlistEntries->firstWhere('package_id', $package->id);
            @endphp

            <div class="package-card">
                @if($package->image)
                    <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}">
                @else
                    <img src="{{ asset('images/default.jpg') }}" alt="No image">
                @endif

                <div class="card-body">
                    <h3>{{ $package->name }}</h3>
                    <p class="location">
                        <i class="fa-solid fa-location-dot"></i> {{ $package->location }}
                    </p>
                    <p class="duration">
                        <i class="fa-solid fa-clock"></i> {{ $package->duration ?? 'Duration not specified' }}
                    </p>
                    <p class="price">From NPR {{ number_format($package->price, 0) }}</p>

                    <div class="card-actions">
                        <button type="button"
                                class="btn wishlist-btn {{ $wishlistEntry ? 'wishlist-active' : '' }}"
                                data-package-id="{{ $package->id }}"
                                data-wishlist-id="{{ $wishlistEntry?->id }}">
                            <i class="fa-solid fa-heart"></i>
                            {{ $wishlistEntry ? 'Added' : 'Wishlist' }}
                        </button>

                        <a href="{{ route('packages.show', $package->id) }}" class="btn">View Details</a>
                    </div>
                </div>
            </div>
        @empty
            <!-- No results handled above in subtitle -->
        @endforelse
    </div> --}}

    <div class="package-grid">
    @forelse($packages as $package)
        @php
            $wishlistEntry = $wishlistEntries->firstWhere('package_id', $package->id);
            // If you have promos relationship on Package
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
                        : 'Save NPR ' . $promo->discount_value }}
                </span>
            @endif

            {{-- Booked Badge --}}
            @auth
                @if($package->bookings()->where('user_id', auth()->id())->exists())
                    <span class="booked-badge">Booked</span>
                @endif
            @endauth

            <div class="card-body">
                <h3>{{ $package->name }}</h3>
                <p class="location"><i class="fa-solid fa-location-dot"></i> {{ $package->location }}</p>
                <p class="duration"><i class="fa-solid fa-clock"></i> {{ $package->duration ?? 'Duration not specified' }}</p>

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

                <div class="card-actions">
                    <button type="button"
                            class="btn wishlist-btn {{ $wishlistEntry ? 'wishlist-active' : '' }}"
                            data-package-id="{{ $package->id }}"
                            data-wishlist-id="{{ $wishlistEntry?->id }}">
                        <i class="fa-solid fa-heart"></i>
                        {{ $wishlistEntry ? 'Added' : 'Wishlist' }}
                    </button>
                    <a href="{{ route('packages.show', $package->id) }}" class="btn">View Details</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-gray-500">No packages found.</p>
    @endforelse
</div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".wishlist-btn").forEach(button => {
        button.addEventListener("click", async () => {
            const packageId = button.getAttribute("data-package-id");
            const wishlistId = button.getAttribute("data-wishlist-id");
            const isActive = button.classList.contains("wishlist-active");

            const url = isActive
                ? `/wishlist/${wishlistId}`   // DELETE by wishlist ID
                : `/wishlist/${packageId}`;

            const method = isActive ? "DELETE" : "POST";

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Accept": "application/json"
                    }
                });

                const data = await response.json();

                if (data.success) {
                    if (isActive) {
                        // Removed from wishlist
                        button.classList.remove("wishlist-active");
                        button.innerHTML = `<i class="fa-solid fa-heart"></i> Wishlist`;
                        button.removeAttribute("data-wishlist-id");
                    } else {
                        // Added to wishlist
                        button.classList.add("wishlist-active");
                        button.innerHTML = `<i class="fa-solid fa-heart"></i> Added`;
                        if (data.wishlist_id) {
                            button.setAttribute("data-wishlist-id", data.wishlist_id);
                        }
                    }
                }

                showMessage(data.message, data.success ? "success" : "error");
            } catch (error) {
                showMessage("Something went wrong.", "error");
            }
        });
    });

    function showMessage(text, type) {
        const container = document.getElementById("message-container");
        const msg = document.createElement("div");

        msg.className = "toast" + (type === "error" ? " error" : "");
        msg.innerHTML = `<i class="fas ${type === "success" ? "fa-check-circle" : "fa-exclamation-circle"}"></i> ${text}`;

        container.appendChild(msg);

        setTimeout(() => msg.remove(), 3000);
    }
});
</script>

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

</style>
</body>
</html>
