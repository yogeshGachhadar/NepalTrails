<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $package->name }} - Tour Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/yourkit.js" crossorigin="anonymous"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">


    <!-- Auth username available to JS -->
    <script>
    window.authUserName = @json(auth()->check() ? auth()->user()->name : 'You');
</script>

</head>
<body class="bg-gray-100 font-sans">

<div class="max-w-6xl mx-auto py-10 px-6">

    <!-- Title -->
    <h1 class="text-4xl font-bold text-teal-700 mb-8">{{ $package->name }}</h1>


<div id="panorama" style="height:500px;"></div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum/build/pannellum.css"/>
<script src="https://cdn.jsdelivr.net/npm/pannellum/build/pannellum.js"></script>

<script>
    const scenes = {
        @foreach($package->panoramas as $p)
        "{{ $p->id }}": {
            // title: "{{ $p->title }}",
            type: "equirectangular",
            panorama: "{{ asset($p->file_path) }}",
            autoLoad: true,
            hotSpots: [
                // Example hotspot linking to another panorama
                @foreach($package->panoramas as $target)
                    @if($target->id !== $p->id)
                    {
                        pitch: 0,   // vertical angle (up/down)
                        yaw: 30,    // horizontal angle (left/right)
                        type: "scene",
                        text: "Go to {{ $target->title }}",
                        sceneId: "{{ $target->id }}"
                    }@if(!$loop->last),@endif
                    @endif
                @endforeach
            ]
        }@if(!$loop->last),@endif
        @endforeach
    };

    // Store viewer instance globally so buttons can call it
    var viewer = pannellum.viewer('panorama', {
        default: {
            firstScene: "{{ optional($package->panoramas->first())->id }}",
            sceneFadeDuration: 1000
        },
        scenes: scenes
    });
</script>

    <!-- Details -->
{{-- <div class="bg-white p-6 rounded-lg shadow mb-10"> --}}
    <div class="bg-white p-6 rounded-lg shadow mb-10 relative">

    <div class="absolute top-4 right-4 text-right">
        <span class="text-base font-semibold text-gray-600">Posted by:</span>
        <span class="text-lg text-teal-700 font-bold">
            {{ $package->agency->name ?? 'Unknown Agency' }}
        </span>
    </div>

    <!-- Location -->
    <p class="mb-2 flex items-center text-gray-700">
        <i class="fa-solid fa-location-dot text-teal-600 mr-2"></i>
        {{ $package->location }}
    </p>

    <!-- Duration -->
    <p class="mb-2 flex items-center text-gray-700">
        <i class="fa-solid fa-clock text-teal-600 mr-2"></i>
        {{ $package->duration }}
    </p>

    <!-- Price -->
    {{-- <p class="mt-2 text-xl font-semibold text-teal-700">
        From NPR {{ number_format($package->price, 0) }}
    </p> --}}

    @php
    // Get first active promo (not expired)
    $promo = $package->promos
        ->where(function($p) {
            return !$p->expiry_date || $p->expiry_date >= now();
        })
        ->first();
@endphp

<!-- Price -->
<p class="mt-2 text-xl font-semibold text-teal-700">
    @if($promo)
        <span class="line-through text-gray-500 mr-2">
            NPR {{ number_format($package->price, 0) }}
        </span>
        <span class="final-price text-red-600">
            @if($promo->discount_type === 'percent')
                NPR {{ number_format($package->price - ($package->price * $promo->discount_value / 100), 0) }}
            @else
                NPR {{ number_format($package->price - $promo->discount_value, 0) }}
            @endif
        </span>
        <span class="discount-badge ml-3 bg-red-600 text-white px-3 py-1 rounded-full text-sm font-bold">
            {{ $promo->discount_type === 'percent'
                ? number_format($promo->discount_value, 0) . '% OFF'
                : 'Flat NPR ' . number_format($promo->discount_value, 0) . ' OFF' }}
        </span>
    @else
        From NPR {{ number_format($package->price, 0) }}
    @endif
</p>

    <!-- Description -->
    <h3 class="mt-4 text-lg font-semibold text-gray-800">Description</h3>
    <p class="mt-2 text-gray-700">
        {{ $package->description ?? 'No description available.' }}
    </p>
</div>

<!-- Includes -->
<div class="bg-white p-6 rounded-lg shadow mb-10">
    <h3 class="text-lg font-semibold text-teal-700 mb-4">Includes</h3>
    <ul class="space-y-2 text-gray-700">
        @foreach($package->includes as $item)
            <li><i class="fa-solid fa-check text-green-600 mr-2"></i> {{ $item }}</li>
        @endforeach
    </ul>
</div>
{{--
   <!-- Gallery -->
<h2 class="text-2xl font-semibold mb-4">More Images</h2>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
    @foreach($package->gallery_images ?? [] as $index => $img)
        <img src="{{ asset('storage/' . $img) }}"
             alt="Gallery image"
             class="w-full h-40 object-cover rounded-lg shadow cursor-pointer"
             onclick="openLightbox({{ $index }})">
    @endforeach
</div>

<!-- Lightbox Modal -->
<div id="lightbox"
     class="fixed inset-0 bg-black bg-opacity-90 hidden z-50 flex items-center justify-center">

    <!-- Close -->
    <button onclick="closeLightbox()"
            class="absolute top-6 right-6 text-white text-3xl hover:text-gray-300">
        &times;
    </button>

    <!-- Previous -->
    <button onclick="prevImage()"
            class="absolute left-6 text-white text-4xl hover:text-gray-300">
        &#10094;
    </button>

    <!-- Image -->
    <img id="lightbox-image"
         class="max-w-[90%] max-h-[90%] rounded-lg shadow-lg">

    <!-- Next -->
    <button onclick="nextImage()"
            class="absolute right-6 text-white text-4xl hover:text-gray-300">
        &#10095;
    </button>
</div>

<script>
    const galleryImages = @json(
        collect($package->gallery_images ?? [])
            ->map(fn($img) => asset('storage/' . $img))
    );

    let currentIndex = 0;

    function openLightbox(index) {
        currentIndex = index;
        document.getElementById('lightbox-image').src = galleryImages[currentIndex];
        document.getElementById('lightbox').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.add('hidden');
        document.body.style.overflow = '';
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % galleryImages.length;
        document.getElementById('lightbox-image').src = galleryImages[currentIndex];
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
        document.getElementById('lightbox-image').src = galleryImages[currentIndex];
    }

    // Keyboard support
    document.addEventListener('keydown', function (e) {
        if (document.getElementById('lightbox').classList.contains('hidden')) return;

        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') nextImage();
        if (e.key === 'ArrowLeft') prevImage();
    });
</script>

<h2 class="text-2xl font-semibold mb-4">Map Location</h2>

<div id="map" style="height:500px;" class="rounded-lg shadow mb-10"></div>

<!-- Leaflet CSS / JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<!-- Leaflet Routing Machine -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<script>
    // Initialize map
    var map = L.map('map').setView(
        [{{ $package->latitude }}, {{ $package->longitude }}],
        13
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Destination marker
    L.marker([{{ $package->latitude }}, {{ $package->longitude }}])
        .addTo(map)
        .bindPopup("<b>{{ $package->name }}</b><br>{{ $package->location }}")
        .openPopup();

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var userLat = position.coords.latitude;
            var userLng = position.coords.longitude;

                console.log("Latitude:", userLat);
    console.log("Longitude:", userLng);

            // Reverse geocode using Nominatim
            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${userLat}&lon=${userLng}&format=json`)
                .then(response => response.json())
                .then(data => {
                    var placeName = data.address.city || data.address.town || data.address.village || data.address.state || data.display_name;

                    // User marker with place name instead of "You are here"
                    L.marker([userLat, userLng])
                        .addTo(map)
                        .bindPopup(`<b>${placeName}</b>`)
                        .openPopup();

                    // Routing
                    var control = L.Routing.control({
                        waypoints: [
                            L.latLng(userLat, userLng),
                            L.latLng({{ $package->latitude }}, {{ $package->longitude }})
                        ],
                        routeWhileDragging: false,
                        showAlternatives: false,
                        addWaypoints: false,
                        draggableWaypoints: false,
                        createMarker: () => null,
                        lineOptions: {
                            styles: [{ color: '#16a34a', weight: 6, opacity: 0.8 }]
                        }
                    }).addTo(map);

                    // Distance + Time card
                    control.on('routesfound', function(e) {
                        var route = e.routes[0];

                          map.fitBounds(L.latLngBounds(route.coordinates), {
                            paddingTopLeft: [20, 20],
                            paddingBottomRight: [260, 20]
                        });
                                            var distanceKm = (route.summary.totalDistance / 1000).toFixed(0);
                        var totalMin = Math.round(route.summary.totalTime / 60);
                        var hours = Math.floor(totalMin / 60);
                        var minutes = totalMin % 60;

                        var midPoint = route.coordinates[
                            Math.floor(route.coordinates.length / 2)
                        ];

                        L.marker(midPoint, {
                            icon: L.divIcon({
                                className: 'route-label',
                                html: `
                                    <div style="
                                        background:#f3f4f6;
                                        border:1px solid #d1d5db;
                                        border-radius:6px;
                                        padding:10px 14px;
                                        min-width:160px;
                                        box-shadow:0 2px 6px rgba(0,0,0,0.25);
                                        font-family:Arial, sans-serif;
                                    ">
                                        <div style="
                                            display:flex;
                                            align-items:center;
                                            gap:10px;
                                            font-size:18px;
                                            font-weight:600;
                                            color:#2e7d32;
                                        ">
                                            <i class="fas fa-car" style="color:#6b7280;"></i>
                                            ${hours} hr ${minutes} min
                                        </div>
                                        <div style="
                                            margin-left:30px;
                                            font-size:15px;
                                            color:#374151;
                                            margin-top:2px;
                                        ">
                                            ${distanceKm} km
                                        </div>
                                    </div>
                                `
                            })
                        }).addTo(map);
                    });
                });

        }, function () {
            alert("Unable to access location. Showing route from default city.");
        });
    }
</script> --}}

<!-- Gallery -->
<h2 class="text-2xl font-semibold mb-4">More Images</h2>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
    @foreach($package->gallery_images ?? [] as $index => $img)
        <img src="{{ asset('storage/' . $img) }}"
             alt="Gallery image"
             class="w-full h-40 object-cover rounded-lg shadow cursor-pointer"
             onclick="openLightbox({{ $index }})">
    @endforeach
</div>

<!-- Lightbox Modal -->
<div id="lightbox"
     class="fixed inset-0 bg-black bg-opacity-90 hidden z-50 flex items-center justify-center">

    <!-- Close -->
    <button onclick="closeLightbox()"
            class="absolute top-6 right-6 text-white text-3xl hover:text-gray-300 z-50">
        &times;
    </button>

    <!-- Previous -->
    <button onclick="prevImage()"
            class="absolute left-6 text-white text-4xl hover:text-gray-300 z-50">
        &#10094;
    </button>

    <!-- Image -->
    <img id="lightbox-image"
         class="max-w-[90%] max-h-[90%] rounded-lg shadow-lg z-40">

    <!-- Next -->
    <button onclick="nextImage()"
            class="absolute right-6 text-white text-4xl hover:text-gray-300 z-50">
        &#10095;
    </button>
</div>

<script>
    // Prepare gallery images
    const galleryImages = @json(
        collect($package->gallery_images ?? [])
            ->map(fn($img) => asset('storage/' . $img))
    );

    let currentIndex = 0;

    function openLightbox(index) {
        currentIndex = index;
        document.getElementById('lightbox-image').src = galleryImages[currentIndex];
        document.getElementById('lightbox').classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        // Hide the map behind the lightbox
        document.getElementById('map').style.visibility = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').classList.add('hidden');
        document.body.style.overflow = '';

        // Show the map again
        document.getElementById('map').style.visibility = 'visible';
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % galleryImages.length;
        document.getElementById('lightbox-image').src = galleryImages[currentIndex];
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
        document.getElementById('lightbox-image').src = galleryImages[currentIndex];
    }

    // Keyboard support
    document.addEventListener('keydown', function (e) {
        if (document.getElementById('lightbox').classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') nextImage();
        if (e.key === 'ArrowLeft') prevImage();
    });
</script>

<h2 class="text-2xl font-semibold mb-4">Map Location</h2>

<div id="map" style="height:500px;" class="rounded-lg shadow mb-10"></div>

<!-- Leaflet CSS / JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

<script>
    var map = L.map('map').setView([{{ $package->latitude }}, {{ $package->longitude }}], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    L.marker([{{ $package->latitude }}, {{ $package->longitude }}])
        .addTo(map)
        .bindPopup("<b>{{ $package->name }}</b><br>{{ $package->location }}")
        .openPopup();

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var userLat = position.coords.latitude;
            var userLng = position.coords.longitude;

            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${userLat}&lon=${userLng}&format=json`)
                .then(response => response.json())
                .then(data => {
                    var placeName = data.address.city || data.address.town || data.address.village || data.address.state || data.display_name;

                    L.marker([userLat, userLng])
                        .addTo(map)
                        .bindPopup(`<b>${placeName}</b>`)
                        .openPopup();

                    var control = L.Routing.control({
                        waypoints: [
                            L.latLng(userLat, userLng),
                            L.latLng({{ $package->latitude }}, {{ $package->longitude }})
                        ],
                        routeWhileDragging: false,
                        showAlternatives: false,
                        addWaypoints: false,
                        draggableWaypoints: false,
                        createMarker: () => null,
                        lineOptions: {
                            styles: [{ color: '#16a34a', weight: 6, opacity: 0.8 }]
                        }
                    }).addTo(map);

                    control.on('routesfound', function(e) {
                        var route = e.routes[0];
                        var distanceKm = (route.summary.totalDistance / 1000).toFixed(0);
                        var totalMin = Math.round(route.summary.totalTime / 60);
                        var hours = Math.floor(totalMin / 60);
                        var minutes = totalMin % 60;

                        var midPoint = route.coordinates[Math.floor(route.coordinates.length / 2)];

                        L.marker(midPoint, {
                            icon: L.divIcon({
                                className: 'route-label',
                                html: `
                                    <div style="background:#f3f4f6;border:1px solid #d1d5db;border-radius:6px;padding:10px 14px;min-width:160px;box-shadow:0 2px 6px rgba(0,0,0,0.25);font-family:Arial, sans-serif;">
                                        <div style="display:flex;align-items:center;gap:10px;font-size:18px;font-weight:600;color:#2e7d32;">
                                            <i class="fas fa-car" style="color:#6b7280;"></i>
                                            ${hours} hr ${minutes} min
                                        </div>
                                        <div style="margin-left:30px;font-size:15px;color:#374151;margin-top:2px;">
                                            ${distanceKm} km
                                        </div>
                                    </div>
                                `
                            })
                        }).addTo(map);
                    });
                });

        }, function () {
            console.log("Unable to access location.");
        });
    }
</script>

<h2 class="text-2xl font-semibold mb-4">Weather Updates</h2>
<div id="weather-widget" class="bg-white p-4 rounded-lg shadow mb-10">
    @if($weather)
        <p class="text-gray-700 flex items-center">
            Current weather in {{ $package->location }}:
            <span id="weather-data" class="font-semibold ml-2">
                {{ $weather['current']['temp_c'] }}°C, {{ $weather['current']['condition']['text'] }}
            </span>
            <img src="{{ $weather['current']['condition']['icon'] }}"
                 alt="Weather icon" class="w-6 h-6 ml-2 inline-block align-middle">
        </p>

        <!-- Traveler Advisory -->
        <p class="text-sm text-green-700 mt-2 font-medium">
            @php
                $temp = $weather['current']['temp_c'];
                $condition = $weather['current']['condition']['text'];
                $humidity = $weather['current']['humidity'];
                $month = \Carbon\Carbon::now()->month;

                if ($month >= 3 && $month <= 5) {
                    echo "Spring season — pleasant weather, ideal for sightseeing and outdoor trips.";
                } elseif ($month >= 6 && $month <= 8) {
                    if ($humidity > 80 || $weather['current']['precip_mm'] > 3) {
                        echo "Monsoon season — expect rain showers, carry umbrella and waterproof gear.";
                    } else {
                        echo "Monsoon season — lush landscapes, but check forecasts before traveling.";
                    }
                } elseif ($month >= 9 && $month <= 11) {
                    echo "Autumn season — clear skies and mild temperatures, perfect for trekking and tours.";
                } else {
                    if ($temp < 15) {
                        echo "Winter season — evenings are chilly, carry a jacket.";
                    } else {
                        echo "Winter season — cool and comfortable, good for daytime travel.";
                    }
                }
            @endphp
        </p>

      <p class="text-sm text-green-700 mt-2 font-medium">
        @if($temp >= 18 && $temp <= 28 && $condition == 'Sunny')
            Perfect for trekking and outdoor tours today.
        @elseif($temp < 15)
            Better for cultural sightseeing and sunrise views, carry a jacket.
        @elseif($humidity > 80)
            Indoor activities recommended — museums, temples, local food tours.
        @else
            Good for general sightseeing, check forecasts for evening plans.
        @endif
    </p>

        <p class="text-xs text-gray-500 mt-1">
            Last updated: {{ $weather['current']['last_updated'] }}
        </p>
    @else
        <p class="text-gray-700">Weather data unavailable at the moment.</p>
    @endif
</div>

<!-- Success Alert for AJAX -->
<div id="ajax-success"
     class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 transition-opacity duration-500">
    <span class="block sm:inline">Review submitted successfully!</span>
</div>

<!-- Error Alert for AJAX -->
<div id="ajax-error"
     class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 transition-opacity duration-500">
    <span class="block sm:inline">Something went wrong. Please try again.</span>
</div>

<!-- Reviews & Ratings -->
<h2 class="text-2xl font-semibold mb-4">Reviews & Ratings</h2>
<div class="mb-10">

    <!-- Average Rating Summary -->
    @php
        $avgRating = $package->reviews()->avg('rating') ?? 0;
        $totalReviews = $package->reviews()->count();
        $userReview = auth()->check() ? $package->reviews()->where('user_id', auth()->id())->first() : null;
    @endphp

    <div class="mb-6">
        <p class="text-lg font-medium text-gray-800">
            Average Rating:
            <span class="text-yellow-500">
                @for ($i = 0; $i < round($avgRating); $i++)
                    <i class="fas fa-star"></i>
                @endfor
            </span>
            <span class="text-gray-600">
                (<span id="avg-rating">{{ number_format($avgRating, 1) }}</span>/5
                from <span id="total-reviews">{{ $totalReviews }}</span> reviews)
            </span>
        </p>
    </div>

    <!-- Individual Reviews -->
    <div id="reviews-list">
        @foreach($package->reviews ?? [] as $review)
            <div class="bg-gray-50 p-4 rounded-md mb-4 shadow-sm">
                <strong class="text-gray-800">{{ $review->user->name }}</strong>
                <span class="text-yellow-500 ml-2">
                    @for ($i = 0; $i < $review->rating; $i++)
                        <i class="fas fa-star"></i>
                    @endfor
                </span>
                <p class="text-gray-700 mt-1">{{ $review->comment }}</p>
            </div>
        @endforeach
    </div>


@auth
    @php
        $userBooking = $package->bookings()
    ->where('email', auth()->user()->email)
    ->where('status', 'paid')
    ->exists();
    @endphp

    @if($userBooking && !$userReview)
        <!-- Review Form -->
        <form id="review-form" action="{{ route('reviews.store', $package) }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-gray-700 mb-1">Your Rating</label>
                <select name="rating" class="border rounded px-3 py-2 w-32">
                    <option value="5">★★★★★</option>
                    <option value="4">★★★★</option>
                    <option value="3">★★★</option>
                    <option value="2">★★</option>
                    <option value="1">★</option>
                </select>
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Your Review</label>
                <textarea name="comment" class="w-full border rounded px-3 py-2" placeholder="Write your review..."></textarea>
            </div>
            <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
                Submit Review
            </button>
        </form>
    @elseif(!$userBooking)
        <p class="text-gray-600">You can only leave a review after booking and completing this trip.</p>
    @endif
@else
    <p class="text-gray-600">Login to leave a review.</p>
@endauth

<script>
document.getElementById('review-form')?.addEventListener('submit', function(e) {
    e.preventDefault();

    let form = e.target;
    let formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(err => Promise.reject(err));
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // show success message
            let msg = document.getElementById('ajax-success');
            msg.classList.remove('hidden');
            msg.style.opacity = '1';

            setTimeout(() => {
                msg.style.opacity = '0';
                setTimeout(() => msg.classList.add('hidden'), 500);
            }, 3000);

            // append new review dynamically into the list
            const reviewsList = document.getElementById('reviews-list');
            const newReview = document.createElement('div');
            newReview.className = "bg-gray-50 p-4 rounded-md mb-4 shadow-sm";
            newReview.innerHTML = `
                <strong class="text-gray-800">${window.authUserName}</strong>
                <span class="text-yellow-500 ml-2">${'<i class="fas fa-star"></i>'.repeat(formData.get('rating'))}</span>
                <p class="text-gray-700 mt-1">${formData.get('comment')}</p>
            `;
            reviewsList.prepend(newReview);

            // update average + count
            let totalReviewsEl = document.getElementById('total-reviews');
            let avgRatingEl = document.getElementById('avg-rating');
            let currentCount = parseInt(totalReviewsEl.innerText);
            let oldAvg = parseFloat(avgRatingEl.innerText);
            let newCount = currentCount + 1;
            let newAvg = ((oldAvg * currentCount) + parseInt(formData.get('rating'))) / newCount;
            totalReviewsEl.innerText = newCount;
            avgRatingEl.innerText = newAvg.toFixed(1);

            // hide the form so user can’t submit again
            form.style.display = 'none';
        }
    })
    .catch(error => {
        let err = document.getElementById('ajax-error');
        err.querySelector('span').innerText = error.errors ? Object.values(error.errors).join(' ') : "Unexpected error occurred.";
        err.classList.remove('hidden');
        err.style.opacity = '1';

        setTimeout(() => {
            err.style.opacity = '0';
            setTimeout(() => err.classList.add('hidden'), 500);
        }, 4000);
    });
});
</script>
{{--
<!-- Floating Chat Button -->
<button id="openChat"
    class="fixed bottom-6 right-6 z-50 bg-teal-600 text-white w-20 h-20 flex items-center justify-center rounded-full shadow-xl hover:bg-teal-700 transition">
    <i class="fa-solid fa-comments text-4xl"></i>
</button>

<div id="chatPopup"
     class="fixed bottom-6 right-6 w-96 h-[500px] bg-white rounded-lg shadow-2xl border border-gray-300 hidden flex flex-col
            transform translate-y-10 opacity-0 transition-all duration-300 ease-out z-50">

    <!-- Header -->
    <div class="bg-teal-600 text-white px-4 py-3 flex justify-between items-center rounded-t-lg">
        <span class="font-semibold">
            Chat with {{ optional($package->agency)->name ?? 'Tour Company' }}
        </span>
        <button id="closeChat" class="text-white hover:text-gray-200 text-2xl">&times;</button>
    </div>

    <!-- Chatify iframe -->
    <div class="flex-1 overflow-hidden" id="chatContent">
        <iframe
            src="{{ $package->agency_id ? route('chatify', ['id' => $package->agency_id]) : '' }}"
            class="w-full h-full border-0">
        </iframe>
    </div>
</div>

<script>
const chatBtn = document.getElementById('openChat');
const chatPopup = document.getElementById('chatPopup');
const closeBtn = document.getElementById('closeChat');
const chatContent = document.getElementById('chatContent');

// Blade provides a JS variable isLoggedIn
const isLoggedIn = @json(auth()->check());

chatBtn.addEventListener('click', () => {
    chatPopup.classList.remove('hidden');
    chatBtn.classList.add('hidden');

    setTimeout(() => {
        chatPopup.classList.remove('translate-y-10','opacity-0');

        if(!isLoggedIn){
            // Replace iframe with login prompt
            chatContent.innerHTML = `
                <div class="flex items-center justify-center h-full text-center p-4">
                    <p class="text-gray-700">Please <a href="{{ route('login') }}" class="text-teal-600 underline">login</a> to start chat.</p>
                </div>
            `;
        }

    },10);
});

closeBtn.addEventListener('click', () => {
    chatPopup.classList.add('translate-y-10','opacity-0');

    setTimeout(() => {
        chatPopup.classList.add('hidden');
        chatBtn.classList.remove('hidden');

        if(!isLoggedIn){
            // Restore iframe for next click
            chatContent.innerHTML = `
                <iframe
                    src="{{ $package->agency_id ? route('chatify', ['id' => $package->agency_id]) : '' }}"
                    class="w-full h-full border-0">
                </iframe>
            `;
        }
    },300);
});
</script> --}}

<!-- Floating Chat Button -->
<button id="openChat"
    class="fixed bottom-6 right-6 z-[1000] bg-teal-600 text-white w-20 h-20 flex items-center justify-center rounded-full shadow-xl hover:bg-teal-700 transition">
    <i class="fa-solid fa-comments text-4xl"></i>
</button>

<div id="chatPopup"
     class="fixed bottom-6 right-6 w-96 h-[500px] bg-white rounded-lg shadow-2xl border border-gray-300 hidden flex flex-col
            transform translate-y-10 opacity-0 transition-all duration-300 ease-out z-[1100]">

    <!-- Header -->
    <div class="bg-teal-600 text-white px-4 py-3 flex justify-between items-center rounded-t-lg">
        <span class="font-semibold">
            Chat with {{ optional($package->agency)->name ?? 'Tour Company' }}
        </span>
        <button id="closeChat" class="text-white hover:text-gray-200 text-2xl">&times;</button>
    </div>

    <!-- Chatify iframe -->
    <div class="flex-1 overflow-hidden" id="chatContent">
        <iframe
            src="{{ $package->agency_id ? route('chatify', ['id' => $package->agency_id]) : '' }}"
            class="w-full h-full border-0">
        </iframe>
    </div>
</div>

<script>
const chatBtn = document.getElementById('openChat');
const chatPopup = document.getElementById('chatPopup');
const closeBtn = document.getElementById('closeChat');
const chatContent = document.getElementById('chatContent');

// Blade provides a JS variable isLoggedIn
const isLoggedIn = @json(auth()->check());

chatBtn.addEventListener('click', () => {
    chatPopup.classList.remove('hidden');
    chatBtn.classList.add('hidden');

    // animate popup in
    setTimeout(() => {
        chatPopup.classList.remove('translate-y-10','opacity-0');

        // If user not logged in, show login message
        if(!isLoggedIn){
            chatContent.innerHTML = `
                <div class="flex items-center justify-center h-full text-center p-4">
                    <p class="text-gray-700">Please <a href="{{ route('login') }}" class="text-teal-600 underline">login</a> to start chat.</p>
                </div>
            `;
        }

    },10);
});

closeBtn.addEventListener('click', () => {
    chatPopup.classList.add('translate-y-10','opacity-0');

    setTimeout(() => {
        chatPopup.classList.add('hidden');
        chatBtn.classList.remove('hidden');

        // Restore iframe for next open if not logged in
        if(!isLoggedIn){
            chatContent.innerHTML = `
                <iframe
                    src="{{ $package->agency_id ? route('chatify', ['id' => $package->agency_id]) : '' }}"
                    class="w-full h-full border-0">
                </iframe>
            `;
        }
    },300);
});
</script>

<!-- Package Details -->
<div class="max-w-4xl mx-auto p-6">
    {{-- <h1 class="text-3xl font-bold mb-4">{{ $package->name }}</h1>
    <p class="text-gray-600 mb-6">{{ $package->description }}</p> --}}

    <!-- Ready to book message -->
    <p class="text-gray-700 mb-4 text-center font-semibold">
        Ready to book this package?
    </p>

<div class="text-center">
    @auth
        @if($package->bookings()
            ->where('user_id', auth()->id())
            ->where('status', \App\Models\Booking::STATUS_PAID)
            ->exists())
            <button style="background-color:#2aa9a1;"
                    class="text-white px-8 py-3 rounded-lg font-bold cursor-not-allowed">
                Booked
            </button>
        @else
            <a href="{{ route('packages.booking', $package->id) }}"
               class="bg-teal-600 text-white px-8 py-3 rounded-lg hover:bg-teal-700 shadow">
                Book Now
            </a>
        @endif
    @else
        <a href="{{ route('login') }}"
           class="bg-teal-600 text-white px-8 py-3 rounded-lg hover:bg-teal-700 shadow">
           Login to Book
        </a>
    @endauth
</div>
</div>
</div>

</body>
</html>
