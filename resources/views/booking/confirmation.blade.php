<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking Confirmation</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

  <div class="max-w-2xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-8 text-center space-y-6">
    <!-- Heading -->
    <h2 class="text-3xl font-bold mb-4" style="color:#2aa9a1;">Payment Successful</h2>

    <p class="text-lg text-gray-700">
      Thank you for booking with us! Below are your tour details.
    </p>

    <div class="border-t border-b py-6 space-y-3">
      <p class="text-lg">Booking for {{ $booking->name }} is confirmed.</p>
      <p class="text-lg">Package: {{ $booking->package->name }}</p>
      <p class="text-lg">Tour Date: {{ $booking->booking_date }}</p>
      <p class="text-lg">Amount Paid: NPR {{ number_format($booking->paid_amount, 0) }}</p>
      <p class="text-sm text-gray-600">
        Transaction ID: {{ $booking->transaction_id }}<br>
        Verified at: {{ $booking->payment_verified_at }}
      </p>

      <!-- Countdown -->
      <div class="mt-6">
        <h3 class="flex items-center justify-center text-xl font-semibold mb-2">
          <!-- Clock Icon -->
          <svg xmlns="http://www.w3.org/2000/svg"
               class="h-6 w-6 mr-2"
               fill="none"
               viewBox="0 0 24 24"
               stroke="currentColor"
               style="color:#2aa9a1;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          Tour Countdown
        </h3>
        <p id="countdown-{{ $booking->id }}" class="text-2xl font-bold text-gray-800"></p>
        <p class="text-sm text-gray-600">
          Countdown until the end of your booking day
        </p>
      </div>
    </div>

    <div>
      <a href="{{ url('/home#packages') }}"
         class="inline-block text-white font-bold px-6 py-3 rounded-lg shadow transition hover:opacity-90"
         style="background-color:#2aa9a1;">
         Go to Packages
      </a>
    </div>
  </div>

  <!-- Countdown Script -->
  <script>
  document.addEventListener("DOMContentLoaded", function() {
    const countdownEl = document.getElementById("countdown-{{ $booking->id }}");

    // If booking_date has no time, default to end of day
    const rawDate = "{{ $booking->booking_date }}";
    const startDate = new Date(rawDate.includes("T") ? rawDate : rawDate + "T23:59:59").getTime();

    function updateCountdown() {
      const now = new Date().getTime();
      const diff = startDate - now;

      if (diff <= 0) {
        countdownEl.innerHTML = "Your tour has started!";
        return;
      }

      const days = Math.floor(diff / (1000 * 60 * 60 * 24));
      const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
      const minutes = Math.floor((diff / (1000 * 60)) % 60);
      const seconds = Math.floor((diff / 1000) % 60);

      countdownEl.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);
  });
  </script>

</body>
</html>