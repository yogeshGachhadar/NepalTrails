<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use Illuminate\Support\Facades\Http;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;
use App\Models\Review;
use App\Models\Promo;
use App\Models\Refund;

class PackageController extends Controller
{

    public function index()
    {
        $agencyId = Auth::id();

        // Only fetch packages belonging to the logged-in agency
        $packages = Package::where('agency_id', $agencyId)->paginate(10);

        // Count only this agency's packages
        $totalPackages = Package::where('agency_id', $agencyId)->count();

            // Fetch promos for this agency
        $promos = \App\Models\Promo::where('agency_id', $agencyId)
                    ->with('package')
                    ->get();

        $bookings = Booking::with(['package'])
                ->whereHas('package', function($q) use ($agencyId) {
                    $q->where('agency_id', $agencyId);
                })
                ->latest()
                ->paginate(10);

        $reviews = Review::with(['user', 'package'])
            ->whereHas('package', function($q) use ($agencyId) {
                $q->where('agency_id', $agencyId);
            })
            ->latest()
            ->paginate(10);

        $refunds = Refund::with(['booking.user', 'booking.package'])
        ->whereHas('booking.package', function($q) use ($agencyId) {
            $q->where('agency_id', $agencyId);
        })
        ->latest()
        ->paginate(10);

        $totalBookings = Booking::whereHas('package', function($q) use ($agencyId) {
            $q->where('agency_id', $agencyId);
        })->count();


        $totalPromos = Promo::where('agency_id', $agencyId)->count();

        // Payments (sum of final_amount for paid bookings)
        $totalPayments = Booking::whereHas('package', function($q) use ($agencyId) {
            $q->where('agency_id', $agencyId);
        })->where('status', 'paid')->sum('final_amount');

        $totalReviews = Review::whereHas('package', function($q) use ($agencyId) {
            $q->where('agency_id', $agencyId);
        })->count();

        return view('agency.dashboard', compact(
            'packages',
            'totalPackages',
            'promos',
            'bookings',
            'reviews',
            'totalBookings',
            'totalPayments',
            'totalReviews',
            'totalPromos',
            'refunds'
        ));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:255',
            'virtual_tour' => 'nullable|string|max:500',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',

        ]);

        // Package::create($request->all());

        // Collect validated data
        $data = $request->only(['name','location','price', 'duration',
      'description','virtual_tour']);

       // Call OpenStreetMap Nominatim API
    if ($request->filled('location')) {
        $response = Http::withHeaders([
            'User-Agent' => 'TourDashboard/1.0' //
        ])->get("https://nominatim.openstreetmap.org/search", [
            'q' => $request->location,
            'format' => 'json',
            'limit' => 1,
        ]);


        if ($response->successful() && count($response->json()) > 0) {
            $coords = $response->json()[0];
            $data['latitude'] = $coords['lat'];
            $data['longitude'] = $coords['lon'];
        }
    }
        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('packages', 'public');
            $data['image'] = $path;
        }

    if ($request->hasFile('gallery_images')) {
    $paths = [];
    foreach ($request->file('gallery_images') as $file) {
        $paths[] = $file->store('packages/gallery', 'public');
    }
    $data['gallery_images'] = $paths;
}

// if ($request->filled('includes')) {
//     // Split by new lines into an array
//     $data['includes'] = explode("\n", trim($request->includes));
// }

if ($request->filled('includes')) {
    $data['includes'] = array_values(
        array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $request->includes))
        )
    );
}

$data['agency_id'] = Auth::id();

// Create package and keep the instance
$package = Package::create($data);


    if ($request->hasFile('panoramas')) {
    foreach ($request->file('panoramas') as $index => $file) {
        $path = $file->store('panoramas', 'public');

        $package->panoramas()->create([
            'file_path' => '/storage/' . $path,
            'title' => $request->input('panorama_titles.' . $index) // custom title
        ]);
    }
}

        // Create package
        // Package::create($data);

        return redirect()->back()->with('success', 'Package added successfully')
        ->with('activeSection','packages');
    }

    public function edit($id)
    {
        $package = Package::findOrFail($id);
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
            'price' => 'required|numeric|min:0',
            'duration' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'virtual_tour' => 'nullable|string|max:500',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:10240',


        ]);

        $package = Package::where('id', $id)->where('agency_id', Auth::id())->firstOrFail();

        // $package = Package::findOrFail($id);

        // $package->update($request->all());

        $data = $request->only(['name','location','price','duration','description','virtual_tour'
]);

   // Auto-fetch coordinates if location changes
        if ($request->filled('location')) {
            $response = Http::withHeaders([
                'User-Agent' => 'TourDashboard/1.0 (admin@yourdomain.com)'
            ])->get("https://nominatim.openstreetmap.org/search", [
                'q' => $request->location,
                'format' => 'json',
                'limit' => 1,
            ]);

            if ($response->successful() && count($response->json()) > 0) {
                $coords = $response->json()[0];
                $data['latitude'] = $coords['lat'];
                $data['longitude'] = $coords['lon'];
            }
        }

        // Handle image replacement
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('packages', 'public');
            $data['image'] = $path;
        }

        // Handle gallery images replacement
    if ($request->hasFile('gallery_images')) {
        $paths = [];
        foreach ($request->file('gallery_images') as $file) {
            $paths[] = $file->store('packages/gallery', 'public');
        }
          $data['gallery_images'] = $paths;
    }

//     if ($request->filled('includes')) {

//     $data['includes'] = explode("\n", trim($request->includes));
// }

if ($request->filled('includes')) {
    $data['includes'] = array_values(
        array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $request->includes))
        )
    );
}

    if ($request->hasFile('panoramas')) {
    foreach ($request->file('panoramas') as $index => $file) {
        $path = $file->store('panoramas', 'public');

        $package->panoramas()->create([
            'file_path' => '/storage/' . $path,
            'title' => $request->input('panorama_titles.' . $index) // custom title
        ]);
    }
}

        $package->update($data);

        return redirect()->route('packages.index')->with('success', 'Package updated successfully')
        ->with('activeSection', 'packages');
    }

    // public function show($id)
    // {
    //     $package = Package::findOrFail($id);
    //     return view('packages.show', compact('package'));
    // }



// public function show($id)
// {
//     $package = Package::findOrFail($id);

//     $apiKey = env('WEATHER_API_KEY');
//     $location = $package->location;

//     // Call WeatherAPI
//     $url = "http://api.weatherapi.com/v1/current.json?key={$apiKey}&q={$location}";
//     $response = Http::get($url);

//     // Handle response safely
//     $weather = $response->successful() ? $response->json() : null;

//     return view('packages.show', compact('package', 'weather'));
// }

    public function show($id)
    {
        $package = Package::findOrFail($id);

        $apiKey = env('WEATHER_API_KEY');

        // Use coordinates instead of location name
        $lat = $package->latitude;
        $lon = $package->longitude;

        $url = "http://api.weatherapi.com/v1/current.json?key={$apiKey}&q={$lat},{$lon}&aqi=no";
        $response = Http::get($url);

        $weather = $response->successful() ? $response->json() : null;

        return view('packages.show', compact('package', 'weather'));
    }

    public function destroy($id)
    {
        // $package = Package::findOrFail($id);

        $package = Package::where('id', $id)->where('agency_id', Auth::id())->firstOrFail();

        $package->delete();

        return redirect()->back()->with('success', 'Package deleted successfully')
        ->with('activeSection','packages');
    }

//     public function showBookingForm(Package $package)
// {
//     return view('packages.booking', compact('package'));
// }

// public function book(Request $request, Package $package)
// {
//     $request->validate([
//         'travel_date' => 'required|date|after:today',
//         'travelers' => 'required|integer|min:1',
//         'special_requests' => 'nullable|string|max:1000',
//     ]);

//     $booking = Booking::create([
//         'user_id' => Auth::id(),
//         'package_id' => $package->id,
//         'travel_date' => $request->travel_date,
//         'travelers' => $request->travelers,
//         'special_requests' => $request->special_requests,
//         'status' => 'pending',
//     ]);

//     return redirect()->route('bookings.show', $booking->id)
//                      ->with('success', 'Your booking has been placed!');
// }


public function search(Request $request)
{
    $query = Package::query();

    // Search by package name OR destination
    if ($request->filled('q')) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', '%' . $request->q . '%')
              ->orWhere('location', 'like', '%' . $request->q . '%');
        });
    }

    // Price range
    if ($request->filled('min_price') && $request->filled('max_price')) {
        $query->whereBetween('price', [$request->min_price, $request->max_price]);
    } elseif ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    } elseif ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    // Duration (optional)
    if ($request->filled('duration')) {
        $query->where('duration', 'like', '%' . $request->duration . '%');
    }

    // If no filters are applied, return empty results
    if (!$request->filled('q') && !$request->filled('min_price') &&
        !$request->filled('max_price') && !$request->filled('duration')) {
        $packages = collect(); // empty collection
    } else {
        $packages = $query->get();
    }

       // Decide which view to render
    if ($request->from === 'landing') {
        // Landing page search → simplified view
        return view('packages.search_landing', [
            'packages' => $packages,
        ]);
    }

    // Wishlist entries for logged-in user
    $wishlistEntries = Auth::check()
        ? Wishlist::where('user_id', Auth::id())->get()
        : collect();

    return view('packages.search_results', [
        'packages' => $packages,
        'wishlistEntries' => $wishlistEntries,
    ]);
}


}
