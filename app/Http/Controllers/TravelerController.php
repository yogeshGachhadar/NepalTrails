<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Review;
use App\Models\Wishlist;
use App\Models\Refund;

class TravelerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $bookings = Booking::with('package')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $reviews = Review::with('package')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $wishlist = Wishlist::with('package')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $recentBookings = Booking::with('package')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5) // show last 5 bookings
            ->get();

         $refunds = Refund::with('booking.package')
        ->whereHas('booking', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->latest()
        ->paginate(10);


        $bookingsCount = Booking::where('user_id', $user->id)->count();
        $reviewsCount  = Review::where('user_id', $user->id)->count();
        $paymentsTotal = Booking::where('user_id', $user->id)->sum('paid_amount');

        return view('traveler.dashboard', compact('bookings','reviews','wishlist','recentBookings','bookingsCount','reviewsCount','paymentsTotal','refunds'));
    }

    public function show(Booking $booking)
    {
        // Ownership check
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $booking->load('package');

        return view('bookings.show', compact('booking'));
    }

    // public function destroy(Booking $booking)
    // {
    //     // Ownership check
    //     if ($booking->user_id !== Auth::id()) {
    //         abort(403, 'Unauthorized action.');
    //     }

    //     // Option A: hard delete
    //     $booking->delete();

    //     // Option B: soft cancel (preferred)
    //     // $booking->update(['status' => 'cancelled']);

    //     // return redirect()->route('traveler.dashboard')
    //     //     ->with('success', 'Booking cancelled successfully.');
    //     return redirect()->route('traveler.dashboard')
    // ->with('success', 'Booking cancelled successfully.')
    // ->with('activeSection', 'bookings');
    // }

    // public function editReview(Review $review)
    // {
    //     if ($review->user_id !== Auth::id()) {
    //         abort(403, 'Unauthorized action.');
    //     }

    //     // Instead of separate view, redirect back to dashboard with review data
    //     return redirect()->route('traveler.dashboard')
    //         ->with('reviewToEdit', $review)
    //         ->with('activeSection', 'reviews');
    // }

//     public function destroy(Booking $booking)
// {
//     // Ownership check
//     if ($booking->user_id !== Auth::id()) {
//         abort(403, 'Unauthorized action.');
//     }

//     // If booking was paid, mark as refunded
//     if ($booking->status === 'paid') {
//         $booking->status = 'refunded';

//         // If you have a payment gateway integration (e.g., Khalti),
//         // call their refund API here using $booking->transaction_id
//         // Khalti::refund($booking->transaction_id);

//     } else {
//         // If not paid yet, just cancel
//         $booking->status = 'cancelled';
//     }

//     $booking->save();

//     return redirect()->route('traveler.dashboard')
//         ->with('success', 'Booking cancelled successfully.')
//         ->with('activeSection', 'bookings');
// }

// public function destroy(Booking $booking)
// {
//     if ($booking->user_id !== Auth::id()) {
//         abort(403, 'Unauthorized action.');
//     }

//     if ($booking->status === \App\Models\Booking::STATUS_PAID) {
//         // Delegate to PaymentController refund logic
//         return app(PaymentController::class)->refundPayment($booking);
//     } else {
//         $booking->update(['status' => \App\Models\Booking::STATUS_CANCELLED]);

//         return redirect()->route('traveler.dashboard')
//             ->with('success', 'Booking cancelled successfully.')
//             ->with('activeSection', 'bookings');
//     }
// }

public function destroy(Request $request, Booking $booking)
{
    if ($booking->user_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    // Validate reason
    $request->validate([
        'reason' => 'required|string|max:255',
        'custom_reason' => 'nullable|string|max:500',
    ]);

    // Determine final reason
    $reason = $request->input('reason');
    if ($reason === 'Other' && $request->filled('custom_reason')) {
        $reason = $request->input('custom_reason');
    }

    if ($booking->status === \App\Models\Booking::STATUS_PAID) {
        // Pass reason into refundPayment
        return app(PaymentController::class)->refundPayment($booking, $reason);
    } else {
        $booking->update(['status' => \App\Models\Booking::STATUS_CANCELLED]);

        Refund::create([
            'booking_id' => $booking->id,
            'transaction_id' => $booking->transaction_id ?? null,
            'amount' => $booking->final_amount,
            'status' => 'failed',
            'reason' => $reason,
        ]);

        return redirect()->route('traveler.dashboard')
            ->with('success', 'Booking cancelled successfully.')
            ->with('activeSection', 'bookings');
    }
}

    public function updateReview(Request $request, Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update($request->only('rating', 'comment'));

        return redirect()->route('traveler.dashboard')
            ->with('success', 'Review updated successfully.')
            ->with('activeSection', 'reviews');
    }

    public function destroyReview(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $review->delete();

        return redirect()->route('traveler.dashboard')
            ->with('success', 'Review deleted successfully.')
            ->with('activeSection', 'reviews');
    }
}
