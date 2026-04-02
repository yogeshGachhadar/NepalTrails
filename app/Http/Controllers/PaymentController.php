<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Refund;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    // public function checkout($bookingId, Request $request)
    // {
    //     $booking = Booking::findOrFail($bookingId);
    //     $amount  = $request->amount; // passed from redirect

    //     return view('payment.checkout', compact('booking', 'amount'));
    // }

    public function checkout($bookingId, Request $request)
{
    $booking = Booking::findOrFail($bookingId);
    $amount  = $request->amount; // optional

    $pidx = $request->query('pidx'); // Khalti returns this

    return view('payment.checkout', compact('booking', 'amount', 'pidx'));
}

// public function initiatePayment(Request $request)
// {
//     $booking = Booking::findOrFail($request->booking_id);

//     $secretKey = env('KHALTI_SECRET_KEY');
//     $endpoint = app()->environment('production')
//         ? 'https://khalti.com/api/v2/epayment/initiate/'
//         : 'https://a.khalti.com/api/v2/epayment/initiate/';

//     // Log the request details
//     Log::info('Khalti request', [
//         'endpoint' => $endpoint,
//         'headers' => ['Authorization' => 'Key ' . $secretKey],
//         'payload' => [
//             'return_url' => route('payment.checkout', $booking->id),
//             'website_url' => url('/'),
//             'amount' => $booking->final_amount * 100,
//             'purchase_order_id' => $booking->id,
//             'purchase_order_name' => $booking->package->name,
//         ]
//     ]);

//     $response = Http::withHeaders([
//         'Authorization' => 'Key ' . $secretKey,
//     ])->post($endpoint, [
//         'return_url' => route('payment.checkout', $booking->id),
//         'website_url' => url('/'),
//         'amount' => $booking->final_amount * 100,
//         'purchase_order_id' => $booking->id,
//         'purchase_order_name' => $booking->package->name,
//     ]);

//     // Log the raw response
//     // Log::info('Khalti response', [
//     //     'status' => $response->status(),
//     //     'body' => $response->body()
//     // ]);

//     return response()->json($response->json());
// }

public function initiatePayment(Request $request)
{
    $booking = Booking::findOrFail($request->booking_id);

    $secretKey = env('KHALTI_SECRET_KEY');
    $endpoint = app()->environment('production')
        ? 'https://khalti.com/api/v2/epayment/initiate/'
        : 'https://a.khalti.com/api/v2/epayment/initiate/';

    // Use amount_charged (advance or full)
    $amountToPay = $booking->amount_charged;

    Log::info('Khalti request', [
        'endpoint' => $endpoint,
        'headers' => ['Authorization' => 'Key ' . $secretKey],
        'payload' => [
            'return_url' => route('payment.checkout', $booking->id),
            'website_url' => url('/'),
            'amount' => $amountToPay * 100,
            'purchase_order_id' => $booking->id,
            'purchase_order_name' => $booking->package->name,
        ]
    ]);

    $response = Http::withHeaders([
        'Authorization' => 'Key ' . $secretKey,
    ])->post($endpoint, [
        'return_url' => route('payment.checkout', $booking->id),
        'website_url' => url('/'),
        'amount' => $amountToPay * 100,
        'purchase_order_id' => $booking->id,
        'purchase_order_name' => $booking->package->name,
    ]);

    return response()->json($response->json());
}
     public function verifyPayment(Request $request)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Key ' . env('KHALTI_SECRET_KEY'),
        ])->post('https://a.khalti.com/api/v2/epayment/lookup/', [
            'pidx' => $request->pidx,
        ]);

        Log::info('Khalti verify response', $response->json());

        if ($response->successful() && $response['status'] === 'Completed') {
            $booking = Booking::findOrFail($request->booking_id);

            $booking->update([
                'status' => 'paid',
                'transaction_id' => $response['transaction_id'],
                'payment_gateway' => 'khalti',
                'paid_amount' => $response['total_amount'] / 100, // Khalti sends in paisa
                'payment_verified_at' => now(),
            ]);

            // Redirect traveler to confirmation page
            return redirect()->route('booking.confirmation', $booking->id);
        }

        // If not successful, return JSON error
        return response()->json([
            'status' => 'error',
            'details' => $response->json()
        ], 400);
    }


    // public function refundPayment(Booking $booking)
    // {
    //     if ($booking->status !== \App\Models\Booking::STATUS_PAID) {
    //         return back()->with('error', 'Only paid bookings can be refunded.');
    //     }

    //     $secretKey = env('KHALTI_SECRET_KEY');
    //     $endpoint = app()->environment('production')
    //         ? "https://khalti.com/api/merchant-transaction/{$booking->transaction_id}/refund/"
    //         : "https://dev.khalti.com/api/merchant-transaction/{$booking->transaction_id}/refund/";

    //     $response = Http::withHeaders([
    //         'Authorization' => 'Key ' . $secretKey,
    //         'Content-Type'  => 'application/json',
    //     ])->post($endpoint, [
    //         'amount' => $booking->paid_amount * 100, // paisa
    //         'reason' => 'Booking cancelled by traveler',
    //     ]);

    //     $refund = Refund::create([
    //         'booking_id'      => $booking->id,
    //         'transaction_id'  => $booking->transaction_id,
    //         'amount'          => $booking->paid_amount,
    //         'status'          => $response->successful() ? 'success' : 'failed',
    //         'reason'          => 'Booking cancelled by traveler',
    //         // 'gateway_response'=> $response->json(),
    //         'gateway_response'=> json_encode($response->json()),
    //     ]);

    //     if ($response->successful()) {
    //         $booking->update(['status' => \App\Models\Booking::STATUS_REFUNDED]);
    //         return redirect()->route('traveler.dashboard')
    //             ->with('success', 'Refund processed successfully.')
    //             ->with('activeSection', 'bookings');
    //     }

    //     $booking->update(['status' => \App\Models\Booking::STATUS_CANCELLED]);
    //     return redirect()->route('traveler.dashboard')
    //         ->with('error', 'Refund request failed. Please contact support.')
    //         ->with('activeSection', 'bookings');
    // }

    public function refundPayment(Booking $booking, $reason = null)
{
    if ($booking->status !== \App\Models\Booking::STATUS_PAID) {
        return back()->with('error', 'Only paid bookings can be refunded.');
    }

    $secretKey = env('KHALTI_SECRET_KEY');
    $endpoint = app()->environment('production')
        ? "https://khalti.com/api/merchant-transaction/{$booking->transaction_id}/refund/"
        : "https://dev.khalti.com/api/merchant-transaction/{$booking->transaction_id}/refund/";

    $response = Http::withHeaders([
        'Authorization' => 'Key ' . $secretKey,
        'Content-Type'  => 'application/json',
    ])->post($endpoint, [
        'amount' => $booking->paid_amount * 100, // paisa
        'reason' => $reason ?? 'Booking cancelled by traveler',
    ]);

    $refund = Refund::create([
        'booking_id'      => $booking->id,
        'transaction_id'  => $booking->transaction_id,
        'amount'          => $booking->paid_amount,
        'status'          => $response->successful() ? 'success' : 'failed',
        'reason'          => $reason ?? 'Booking cancelled by traveler', // ✅ traveler’s reason
        'gateway_response'=> json_encode($response->json()),
    ]);

    if ($response->successful()) {
        $booking->update(['status' => \App\Models\Booking::STATUS_REFUNDED]);
        return redirect()->route('traveler.dashboard')
            ->with('success', 'Refund processed successfully.')
            ->with('activeSection', 'bookings');
    }

    $booking->update(['status' => \App\Models\Booking::STATUS_CANCELLED]);
    return redirect()->route('traveler.dashboard')
        ->with('error', 'Refund request failed. Please contact support.')
        ->with('activeSection', 'bookings');
}

}
