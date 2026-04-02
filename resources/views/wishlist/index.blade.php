<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Wishlist - NepalTrails</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .wishlist-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        h2 {
            font-size: 28px;
            font-weight: 700;
            text-transform: uppercase;
            color: #000;
            margin-bottom: 20px;
            text-align: center;
        }

        .wishlist-subtitle {
            font-size: 16px;
            font-weight: 500;
            text-transform: uppercase;
            color: #888;
            margin-bottom: 30px;
            text-align: center;
        }

        /* Horizontal card layout */
        .package-card {
            display: flex;
            align-items: stretch;
            border: 1px solid #eee;
            border-radius: 8px;
            background: #fff;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .package-card img {
            width: 220px;
            height: auto;
            object-fit: cover;
            border-right: 1px solid #eee;
        }

        .card-body {
            flex: 1;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Left side: package info */
        .card-info {
            flex: 2;
            text-align: left;
        }

        .card-info h3 {
            font-size: 18px;
            margin-bottom: 8px;
            color: #222;
        }

        .location, .duration {
            font-size: 14px;
            color: #777;
            margin-bottom: 6px;
        }

        .location i, .duration i {
            color: #2aa9a1; /* teal accent */
            margin-right: 6px;
            font-size: 14px;
        }

        .price {
            font-weight: bold;
            margin-top: 8px;
            color: #000;
        }

        /* Right side: actions */
        .card-actions {
            flex: 1;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn {
            padding: 6px 14px;
            background: #2aa9a1; /* teal accent */
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #238b84;
        }

        .btn-danger {
            background: #e74c3c;
            color: #fff;
        }
        .btn-danger:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <div class="wishlist-container">
        <!-- Success Message -->
        @if(session('success'))
            <div id="success-msg" class="bg-green-100 text-green-700 p-3 rounded flex items-center mb-4 shadow">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
            <script>
                setTimeout(() => {
                    const msg = document.getElementById('success-msg');
                    if (msg) msg.remove();
                }, 3000);
            </script>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div id="error-msg" class="bg-red-100 text-red-700 p-3 rounded flex items-center mb-4 shadow">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>
            <script>
                setTimeout(() => {
                    const msg = document.getElementById('error-msg');
                    if (msg) msg.remove();
                }, 3000);
            </script>
        @endif

        <h2>My Wishlist</h2>
        <p class="wishlist-subtitle">Your saved travel packages</p>

        <!-- Back to Homepage Button -->
        <div class="text-center mb-6">
            <a href="{{ route('home') }}#packages"
            class="inline-flex items-center px-4 py-2 bg-teal-600 text-white text-sm font-medium rounded hover:bg-teal-700 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to Featured Packages
            </a>
        </div>

        @if($wishlist->isEmpty())
            <p style="text-align:center; color:#666;">You have no packages in your wishlist yet.</p>
        @else
            @foreach($wishlist as $item)
                @php $package = $item->package; @endphp

                <div class="package-card">
                    @if($package->image)
                        <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}">
                    @else
                        <img src="{{ asset('images/default.jpg') }}" alt="No image">
                    @endif

                    <div class="card-body">
                        <!-- Left side info -->
                        <div class="card-info">
                            <h3>{{ $package->name }}</h3>
                            <p class="location">
                                <i class="fa-solid fa-location-dot"></i> {{ $package->location }}
                            </p>
                            <p class="duration">
                                <i class="fa-solid fa-clock"></i> {{ $package->duration ?? 'Duration not specified' }}
                            </p>
                            <p class="price">From NPR {{ number_format($package->price, 0) }}</p>
                        </div>

                        <!-- Right side actions -->
                        <div class="card-actions">
                            <form method="POST" action="{{ route('wishlist.destroy', $item->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fa-solid fa-trash"></i> Remove
                                </button>
                            </form>

                            <a href="{{ route('packages.show', $package->id) }}" class="btn">
                                <i class="fa-solid fa-eye"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</body>
</html>
