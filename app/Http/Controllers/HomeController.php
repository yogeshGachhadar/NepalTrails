<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;
use App\Models\Promo;
class HomeController extends Controller
{

    public function index()
    {
        $packages = Package::latest()->take(100)->get();
        $promo = Promo::where('expiry_date', '>=', now())->latest()->first();

        //  $reviews = \App\Models\Review::with('user')
        //     ->latest()
        //     ->take(6) // limit to 6 testimonials
        //     ->get();

        $wishlistEntries = collect();

        if (Auth::check()) {

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // Get both wishlist entry IDs and package IDs
            $wishlistEntries = $user->wishlist()->get(['id', 'package_id']);
        }

        return view('homepage', compact('packages', 'wishlistEntries','promo'));
    }


    public function landing()
    {
        //show latest 4 packages
        $packages = Package::latest()->take(4)->get();

        // Option 2: only show those marked as featured
        // $featured = Package::where('is_featured', true)->take(6)->get();

        return view('landingpage', compact('packages'));
    }

    public function latestReviews()
    {
        return \App\Models\Review::with('user')
            ->latest()
            ->take(6)
            ->get();
    }

}
