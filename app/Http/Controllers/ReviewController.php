<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{

    public function store(Request $request, Package $package)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        // Check if user already reviewed this package
        $existingReview = $package->reviews()->where('user_id', Auth::id())->first();

        if ($existingReview) {
            return response()->json([
                'success' => false,
                'errors' => ['You have already submitted a review for this package.']
            ], 422);
        }

        $user = Auth::user();

        $userBooking = $package->bookings()
            ->where('email', $user->email)
            ->where('status', 'paid')
            ->exists();

        if (!$userBooking) {
            return response()->json([
                'success' => false,
                'errors' => ['You can only review after completing a booking for this package.']
            ], 422);
        }

        $package->reviews()->create([
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return response()->json(['success' => true]);
    }

}
