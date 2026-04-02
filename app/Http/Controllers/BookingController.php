<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Promo;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function showBookingForm(Package $package)
    {
        return view('packages.booking', compact('package'));
    }

    public function store(Request $request, $packageId)
    {
        $package = Package::findOrFail($packageId);

        // Validate booking fields
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'          => 'required|email',
            'phone'          => 'required|string',
            'adults'         => 'required|integer|min:1',
            'children'       => 'nullable|integer|min:0',
            'booking_date'   => 'required|date',
            'promo_code'     => 'nullable|string',
            'payment_option' => 'required|in:advance,full',
        ]);

        $travelers = $validated['adults'] + ($validated['children'] ?? 0);
        $total     = $travelers * $package->price;
        $discount  = 0;

        // Promo validation
        if (!empty($validated['promo_code'])) {
            $promo = Promo::where('code', $validated['promo_code'])
                        ->where('package_id', $package->id)
                        ->active()
                        ->first();

            if ($promo && !$promo->isExpired() &&
                (!$promo->usage_limit || $promo->used_count < $promo->usage_limit)) {

                $discount = $promo->calculateDiscount($total);
                $promo->increment('used_count');
            }
        }

        $finalAmount = max(0, $total - $discount);

        // Payment option handling
        switch ($validated['payment_option']) {
            case 'advance':
                if ($package->prepayment_amount) {
                    // If DB has a value, use it per traveler
                    $amountToCharge = $package->prepayment_amount * $travelers;
                } else {
                    // Fallback: 20% of final total
                    $amountToCharge = $finalAmount * 0.2;
                }
                $remainingAmount = $finalAmount - $amountToCharge;
                break;

            case 'full':
                $amountToCharge   = $finalAmount;
                $remainingAmount  = 0;
                break;
        }

        $booking = $package->bookings()->create([
            'user_id'        => Auth::id(),
            'name'      => $validated['name'],
            'email'           => $validated['email'],
            'phone'           => $validated['phone'],
            'adults'          => $validated['adults'],
            'children'        => $validated['children'],
            'booking_date'    => $validated['booking_date'],
            'total_amount'    => $total,
            'discount_amount' => $discount,
            'final_amount'    => $finalAmount,
            'promo_code'      => $validated['promo_code'] ?? null,
            'payment_option'  => $validated['payment_option'],
            'amount_charged'  => $amountToCharge,
            'remaining_amount'=> $remainingAmount,
        ]);

        return redirect()->route('payment.checkout', [
            'booking' => $booking->id,
            'amount'  => $amountToCharge,
        ])->with('success', 'Booking completed successfully!');
    }

    public function confirmation($id)
    {
        $booking = Booking::findOrFail($id);
        return view('booking.confirmation', compact('booking'));
    }
}
