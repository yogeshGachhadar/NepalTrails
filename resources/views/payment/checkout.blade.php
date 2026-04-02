<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Payment</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans">

<div id="payment-container" class="max-w-lg mx-auto p-8 bg-white shadow-lg rounded-lg mt-12">
    <h2 class="text-2xl font-bold mb-6 text-teal-700">Booking Payment</h2>

    <div class="space-y-2 text-gray-700">
        <p><strong>Package:</strong> {{ $booking->package->name }}</p>
        <p><strong>Travelers:</strong> {{ $booking->adults + $booking->children }}</p>
        <p><strong>Total:</strong> NPR {{ number_format($booking->final_amount, 0) }}</p>
        <p><strong>Amount to Pay Now:</strong>
            <span class="text-black font-semibold">
                NPR {{ number_format($amount, 0) }}
            </span>
        </p>
    </div>

    <button id="payment-button"
            class="w-full bg-teal-600 text-white px-6 py-3 rounded-lg font-semibold shadow hover:bg-teal-700 transition mt-6">
        Pay with Khalti
    </button>
</div>

<script>
document.getElementById("payment-button").onclick = function () {
    fetch("{{ url('/api/initiate-payment') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            booking_id: {{ $booking->id }}
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.payment_url) {
            window.location.href = data.payment_url; // redirect to Khalti hosted payment page
        } else {
            alert("Failed to initiate payment: " + JSON.stringify(data));
        }
    })
    .catch(err => {
        alert("Error initiating payment: " + err.message);
    });
};
</script>

@if(isset($pidx))
<script>
    document.getElementById('payment-container').innerHTML =
        "<p class='text-gray-600'>Verifying payment, please wait...</p>";

    fetch("{{ url('/api/verify-payment') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            pidx: "{{ $pidx }}",
            booking_id: {{ $booking->id }}
        })
    })
    .then(response => {
        if (response.redirected) {
            window.location.href = response.url;
        } else {
            return response.json();
        }
    })
    .then(data => {
        if (data && data.status === 'error') {
            document.getElementById('payment-container').innerHTML += `
                <p class="text-red-600 mt-4">Payment verification failed. Please contact support.</p>
            `;
        }
    })
    .catch(err => {
        document.getElementById('payment-container').innerHTML += `
            <p class="text-red-600 mt-4">Error verifying payment: ${err.message}</p>
        `;
    });
</script>
@endif

</body>
</html>