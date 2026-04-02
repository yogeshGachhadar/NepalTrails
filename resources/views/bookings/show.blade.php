<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Details</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-3xl mx-auto mt-10 bg-white shadow rounded-lg p-6">

        <!-- Heading -->
        <h2 class="text-2xl font-semibold mb-6 text-teal-700">Booking Details</h2>

        <!-- Booking Info -->
        <div class="space-y-3 text-gray-700 text-sm md:text-base">
            <p><strong>Trip:</strong> {{ $booking->package->name }}</p>
            <p><strong>Duration:</strong> {{ $booking->package->duration }}</p>
            <p><strong>Travelers:</strong> {{ $booking->adults + $booking->children }}</p>
            <p><strong>Booking Date:</strong> {{ $booking->booking_date }}</p>
            <p><strong>Status:</strong> {{ ucfirst($booking->status) }}</p>
            <p><strong>Price (per person):</strong> NRP {{ number_format($booking->package->price, 2) }}</p>

            <p><strong>Pre-payment Amount:</strong> NRP {{ number_format($booking->amount_charged, 2) }}</p>
            <p><strong>Total Amount:</strong> NRP {{ number_format($booking->total_amount, 2) }}</p>
            <p><strong>Discount:</strong> NRP {{ number_format($booking->discount_amount, 2) }}</p>
            <p><strong>Final Amount:</strong> NRP {{ number_format($booking->final_amount, 2) }}</p>
            <p><strong>Payment Option:</strong> {{ ucfirst($booking->payment_option) }}</p>
            <p><strong>Amount Charged:</strong> NRP {{ number_format($booking->amount_charged, 2) }}</p>
            <p><strong>Remaining Amount:</strong> NRP {{ number_format($booking->remaining_amount, 2) }}</p>
        </div>

        <div class="mt-8">
            <button onclick="window.history.back()"
                    style="background-color:#2aa9a1;"
                    class="text-white px-4 py-2 rounded hover:bg-teal-600 transition-colors duration-200">
                Back to My Bookings
            </button>
        </div>
    </div>
</body>
</html>
