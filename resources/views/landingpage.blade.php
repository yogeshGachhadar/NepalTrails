<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NepalTrails</title>

    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">

    <!-- font awesome cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!--custom css-->
    <link rel = "stylesheet" href = "{{asset('css/utility.css')}}">
    <link rel = "stylesheet" href = "{{asset('css/style.css')}}">
    <link rel = "stylesheet" href = "{{asset('css/responsive.css')}}">
</head>
<body>
    <!--navbar-->
    <nav class="navbar">
        <div class="container flex">
            <a href="index.html" class="site-brand">
                Nepal<span>Trails</span>
            </a>
            <button type="button" id="navbar-show-btn" class="flex">
                <i class="fas fa-bars"></i>
            </button>
            <div id="navbar-collapse">
                <button type="button" id="navbar-close-btn" class="flex">
                    <i class="fas fa-times"></i>
                </button>
                <ul class="navbar-nav">
                   <li class="nav-item">
                        <a href="#home" class="nav-link">Home</a>
                    </li>
                        <li class="nav-item">
                        <a href="#featured" class="nav-link">Destinations</a>
                    </li>
                        <li class="nav-item">
                        <a href="#services" class="nav-link">Services</a>
                    </li>
                        <li class="nav-item">
                        <a href="#packages" class="nav-link">Packages</a>
                    </li>
                        <li class="nav-item">
                        <a href="{{route('login')}}" class="nav-link">Login</a>
                    </li>
                        <li class="nav-item">
                        <a href="{{route('register')}}" class="nav-link">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!--end of navbar-->

    <!--header-->
    {{-- <header id="home" class="flex">
        <div class="container">
            <div class="header-title">
                <h1>Leave Your Footprints</h1>
                <p>Discover the beauty of Nepal and beyond.
                Browse tour packages, plan your trip, and leave unforgettable footprints on every journey.</p>
            </div>
            <div class="header-form">
                <h2>Choose your Travel location:</h2>
                <form class="flex">
                    <input type="text" class="form-control" placeholder="Destination name">
                    <input type="date" class="form-control" placeholder="Date">
                    <input type="number" class="form-control" placeholder="Price (NPR)">
                    <input type="submit" class="btn" value="Search">
                </form>
            </div>
        </div>
    </header> --}}

        <header id="home" class="flex">
        <div class="container">
            <div class="header-title">
                <h1>Leave Your Footprints</h1>
                <p>Discover the beauty of Nepal and beyond.
                Browse tour packages, plan your trip, and leave unforgettable footprints on every journey.</p>
            </div>
            <div class="header-form">
                <h2>Choose your Travel location:</h2>
                <form class="flex" action="{{ route('packages.search') }}" method="GET">
                                 <input type="hidden" name="from" value="landing">

    <input
        type="text"
        name="q"
        class="form-control"
        placeholder="Destination or Package"
        value="{{ request('q') }}"
    >

    <input
        type="number"
        name="min_price"
        class="form-control"
        placeholder="Min Price (NPR)"
        value="{{ request('min_price') }}"
    >

    <input
        type="number"
        name="max_price"
        class="form-control"
        placeholder="Max Price (NPR)"
        value="{{ request('max_price') }}"
    >

    <input type="submit" class="btn" value="Search">

</form>

            </div>
        </div>
    </header>

    <!--featured section-->
    <section id = "featured" class = "py-4">
        <div class = "container">
            <div class = "title-wrap">
                <span class = "sm-title">know about some places before your travel</span>
                <h2 class = "lg-title">top destinations</h2>
            </div>

            <div class = "featured-row">
                <div class = "featured-item my-2 shadow">
                    <img src = "images/geetangey-J0yySgR8Kok-unsplash.jpg" alt = "featured place">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                Chitwan National Park, Chitwan
                            </span>
                            <div>
                                <p class = "text">Chitwan National Park is Nepal’s first national <br>park and a UNESCO World Heritage Site, known<br> for its rich biodiversity and adventure experiences.</p>
                            </div>
                        </div>
                    </div>

                    <div class = "featured-item my-2 shadow">
                        <img src = "images/kabita-darlami-v_iTE6Zy28A-unsplash.jpg" alt = "featured place">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                Birth place of Gautam Buddha, Lumbini
                            </span>
                            <div>
                                <p class = "text">Lumbini is a UNESCO World Heritage Site,<br> revered as the birthplace of Lord Buddha. <br>It is a peaceful sanctuary with monasteries, <br>gardens, and the sacred Maya Devi Temple.</p>
                            </div>
                        </div>
                    </div>

                    <div class = "featured-item my-2 shadow">
                        <img src = "images/kabita-darlami-7yg_76yPHFY-unsplash.jpg" alt = "featured place">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                Mustang valley, Mustang
                            </span>
                            <div>
                                <p class = "text">Known as the “Kingdom of Lo,” Mustang Valley<br> offers dramatic landscapes, ancient caves, and <br>Tibetan-influenced culture. It is a paradise <br>for trekkers and explorers.</p>
                            </div>
                        </div>
                    </div>

                    <div class = "featured-item my-2 shadow">
                        <img src = "images/pexels-nishant-rana-107474724-16886358.jpg" alt = "featured place">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                Tea Garden, Kanyam
                            </span>
                            <div>
                                <p class = "text">Kanyam Tea Garden is a scenic hill station <br>in eastern Nepal, famous for its lush tea <br>plantations, cool climate, and breathtaking <br>sunrise views over rolling green hills.</p>
                            </div>
                        </div>
                    </div>

                    <div class = "featured-item my-2 shadow">
                        <img src = "images/samrat-khadka-YlQvtieHmQg-unsplash.jpg" alt = "featured place">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                Hilltop town, Bandipur
                            </span>
                            <div>
                                <p class = "text">Bandipur is a charming hilltop town with <br>preserved Newari culture, cobblestone streets,<br> and panoramic Himalayan views.</p>
                            </div>
                        </div>
                    </div>

                    <div class = "featured-item my-2 shadow">
                        <img src = "images/ratul-raha-X08i7QDlXI8-unsplash.jpg" alt = "featured place">
                        <div class = "featured-item-content">
                            <span>
                                <i class = "fas fa-map-marker-alt"></i>
                                Fewa lake, Pokhara
                            </span>
                            <div>
                                <p class = "text">Fewa Lake is the heart of Pokhara, offering <br>serene boat rides with reflections of the <br>Annapurna range. The Tal Barahi Temple sits <br>on an island at its center.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end of featured section -->

          <!--services section -->
<section id="services" class="py-4">
    <div class="container">
        <div class="title-wrap">
            <span class="sm-title">Why travelers trust us</span>
            <h2 class="lg-title">Why Choose NepalTrails</h2>
        </div>

        <div class="services-row">
            <div class="services-item">
                <span class="services-icon"><i class="fas fa-map-marked-alt"></i></span>
                <h3>Best Destinations</h3>
                <p class="text">Handpicked treks and tours across Nepal’s most breathtaking locations.</p>
            </div>

            <div class="services-item">
                <span class="services-icon"><i class="fas fa-bolt"></i></span>
                <h3>Instant Booking</h3>
                <p class="text">Secure your trip in seconds with our streamlined booking system.</p>
            </div>

            <div class="services-item">
                <span class="services-icon"><i class="fas fa-money-bill-wave"></i></span>
                <h3>Affordable Prices</h3>
                <p class="text">Competitive rates without compromising on quality or experience.</p>
            </div>

            {{-- <div class="services-item">
                <span class="services-icon"><i class="fas fa-user-shield"></i></span>
                <h3>Trusted Agencies</h3>
                <p class="text">Verified local partners ensuring safety, authenticity, and reliability.</p>
            </div> --}}
        </div>
    </div>
</section>


        <!-- featured packages section -->
<section id="packages" class="featured-packages py-4">
     <div class="title-wrap">
        <span class="sm-title">Find your perfect trip</span>
        <h2 class="lg-title">Featured Packages</h2>
    </div>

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

              @if($promo)
                <span class="discount-badge">
                    {{ $promo->discount_type === 'percent'
                        ? number_format($promo->discount_value, 0) . '% OFF'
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
                    {{-- <p class="price">From NPR {{ number_format($package->price, 0) }}</p> --}}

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
<!-- end of featured packages section -->


        <!-- footer section -->
        <footer class="footer">
        <div class="container footer-grid">

            <div class="footer-column">
            <h3 class="brand">NepalTrails</h3>
            <p>Explore Nepal’s best destinations, enjoy unbeatable prices, and book your perfect getaway instantly.</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-google"></i></a>
            </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-column">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#featured">Destinations</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#packages">Packages</a></li>
            </ul>
            </div>

            <div class="footer-column">
            <h4>Destinations</h4>
            <ul>
                <li><a href="#">Kathmandu</a></li>
                <li><a href="#">Chitwan</a></li>
                <li><a href="#">Mustang</a></li>
                <li><a href="#">Ghandruk</a></li>
                <li><a href="#">Ilam</a></li>
            </ul>
            </div>

            <div class="footer-column">
            <h4>Our Activities</h4>
            <ul>
                <li><a href="#">Trekking</a></li>
                <li><a href="#">Peak Climbing</a></li>
                <li><a href="#">River Rafting</a></li>
                <li><a href="#">Cultural Tour</a></li>
            </ul>
            </div>

        </div>
        </footer>

        <!-- js -->
        <script src = "{{asset('js/script.js')}}"></script>
    </body>
</html>
