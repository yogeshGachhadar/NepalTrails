<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NepalTrails Traveler Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">
  <!-- Sidebar -->
  {{-- <aside id="sidebar" class="w-64 bg-gray-900 text-white flex-col"> --}}

<aside class="hidden md:flex w-64 bg-gray-900 text-white flex-col">
  <div class="p-6 text-2xl font-bold">
    Nepal<span class="text-teal-400">Trails</span>
  </div>
  <nav class="flex-1 px-4 space-y-2">
  <a href="#" data-section="dashboard" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
  </a>
    <a href="#" data-section="bookings" class="nav-link flex items-center p-2 rounded hover:bg-gray-800">
      <i class="fas fa-suitcase-rolling mr-2"></i> My Bookings
    </a>
    <a href="#" data-section="reviews" class="nav-link flex items-center p-2 rounded hover:bg-gray-800">
      <i class="fas fa-star mr-2"></i> Reviews
    </a>
    <a href="#" data-section="payments" class="nav-link flex items-center p-2 rounded hover:bg-gray-800">
      <i class="fas fa-credit-card mr-2"></i> Payments
    </a>
     <a href="#" data-section="refunds" class="nav-link flex items-center p-2 rounded hover:bg-gray-800">
      <i class="fas fa-undo-alt mr-2"></i> Refunds
    </a>
    <a href="{{ route('chatify') }}" data-section="chat" class="nav-link flex items-center p-2 rounded hover:bg-gray-800">
    <i class="fas fa-comments mr-2"></i> Live Chat
</a>
</nav>
  {{-- <div class="p-4 border-t border-gray-700">
    <form method="POST" action="{{ route('traveler.logout') }}">
    @csrf
    <button type="submit"
            class="flex items-center p-2 rounded hover:bg-red-600 hover:text-white transition-colors duration-300 ease-in-out w-full text-left">
      <i class="fas fa-sign-out-alt mr-2"></i> Logout
    </button>
  </form>
  </div> --}}
  <div class="p-4 border-t border-gray-700">
  <a href="{{ route('home') }}"
     class="flex items-center p-2 rounded hover:bg-gray-800 hover:text-white transition-colors duration-300 ease-in-out w-full text-left">
    <i class="fas fa-home mr-2"></i> Back to Home
  </a>
</div>
</aside>

  <!-- Main content -->
  <main class="flex-1 p-6">
    <!-- Topbar -->
<div class="flex justify-between items-center bg-white shadow rounded p-4 mb-6">
  <button id="menuBtn" class="md:hidden text-gray-700 text-2xl">
    <i class="fas fa-bars"></i>
  </button>
 <div>
    <h1 class="text-xl font-semibold">Traveler Dashboard</h1>
    <p class="text-gray-600 text-sm mt-2 flex items-center space-x-2">
      <i class="fas fa-hand-paper text-teal-500"></i>
      <span>Welcome back, {{ Auth::user()->name }}</span>
    </p>
  </div>

  <div class="relative">
    <button id="profileBtn" class="flex items-center space-x-2 bg-gray-100 px-3 py-2 rounded hover:bg-gray-200">
      <i class="fas fa-user-circle text-gray-700 text-xl"></i>
      <span class="text-gray-700">Traveler</span>
      <i class="fas fa-chevron-down text-gray-500 text-sm"></i>
    </button>
    <!-- Dropdown -->
    <ul id="profileMenu" class="absolute right-0 mt-2 w-40 bg-white shadow-lg rounded hidden">
      <li>
        <a href="#" class="block px-4 py-2 hover:bg-teal-500 hover:text-white nav-link" data-section="profile">
            <i class="fas fa-id-badge mr-2"></i> Profile
        </a>
        <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
              class="w-full text-left block px-4 py-2 hover:bg-teal-500 hover:text-white transition">
        <i class="fas fa-right-from-bracket mr-2"></i> Logout
      </button>
                </form>
    </ul>
  </div>
</div>

  <!-- Dashboard Section -->
  <section id="dashboard">
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">

    <!-- My Bookings -->
<div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition">
  <div>
    <h3 class="text-gray-500 text-sm">My Bookings</h3>
    <p class="text-2xl font-bold text-gray-800">{{ $bookingsCount }}</p>
  </div>
  <i class="fas fa-suitcase-rolling text-blue-500 text-2xl"></i>
</div>

<!-- Reviews -->
<div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition">
  <div>
    <h3 class="text-gray-500 text-sm">Reviews</h3>
    <p class="text-2xl font-bold text-gray-800">{{ $reviewsCount }}</p>
  </div>
  <i class="fas fa-star text-yellow-500 text-2xl"></i>
</div>

<!-- Payments -->
<div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition">
  <div>
    <h3 class="text-gray-500 text-sm">Payments</h3>
    <p class="text-2xl font-bold text-gray-800">NPR {{ number_format($paymentsTotal, 0) }}</p>
  </div>
  <i class="fas fa-credit-card text-teal-500 text-2xl"></i>
</div>

</div>

<!-- Recent Bookings Table -->
<div class="bg-white shadow rounded overflow-hidden">
  <div class="flex justify-between items-center p-4 border-b">
    <h3 class="font-semibold text-gray-700">Recent Bookings</h3>
    {{-- <a href="{{ route('packages.index') }}"
       class="bg-teal-500 text-white px-3 py-1 rounded hover:bg-teal-600">
      <i class="fas fa-plus mr-1"></i> Add Booking
    </a> --}}
  </div>
  <div class="overflow-x-auto">
    <table class="w-full text-left min-w-[600px]">
      <thead class="bg-gray-100 text-gray-600">
        <tr>
          <th class="px-4 py-2">Booking ID</th>
          <th class="px-4 py-2">Traveler</th>
          <th class="px-4 py-2">Destination</th>
          <th class="px-4 py-2">Package</th>
          <th class="px-4 py-2">Status</th>
          <th class="px-4 py-2">Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentBookings as $booking)
          <tr class="border-t">
            <td class="px-4 py-2">{{ $booking->id }}</td>
            <td class="px-4 py-2">{{ $booking->name }}</td>
            <td class="px-4 py-2">{{ $booking->package->location ?? 'N/A' }}</td>
            <td class="px-4 py-2">{{ $booking->package->name }}</td>
            {{-- <td class="px-4 py-2">
                @if($booking->status === 'pending')
                    <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded text-sm">Pending</span>
                @elseif($booking->status === 'paid')
                    <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-sm">Confirmed</span>
                @elseif($booking->status === 'cancelled')
                    <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-sm">Cancelled</span>
                @endif
            </td> --}}

            <td class="px-4 py-2">
                @if($booking->status === \App\Models\Booking::STATUS_PENDING)
                    <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded text-sm">Pending</span>
                @elseif($booking->status === \App\Models\Booking::STATUS_PAID)
                    <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-sm">Confirmed</span>
                @elseif($booking->status === \App\Models\Booking::STATUS_CANCELLED)
                    <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-sm">Cancelled</span>
                @elseif($booking->status === \App\Models\Booking::STATUS_REFUNDED)
                    <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-sm">Refunded</span>
                @endif
            </td>
            <td class="px-4 py-2">{{ $booking->booking_date }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
              No recent bookings found.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
  </section>

  <!-- New Chat section -->
    <section id="chat" class="hidden">
        <iframe src="{{ route('chatify') }}"
                class="w-full h-[80vh] border rounded shadow"></iframe>
    </section>


<!-- Profile Section -->
<section id="profile" class="hidden">
  <h2 class="text-2xl font-bold text-teal-700 mb-6">Update Profile</h2>

  <div class="bg-white shadow rounded-lg p-6">
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
      @csrf
      @method('PUT')

      <!-- Success Message -->
      @if(session('success'))
        <div id="success-msg" class="bg-green-100 text-green-700 p-3 rounded flex items-center mb-4">
          <i class="fas fa-check-circle mr-2"></i>
          {{ session('success') }}
        </div>
        <script>
          setTimeout(() => {
            const msg = document.getElementById('success-msg');
            if (msg) msg.remove();
          }, 3000);
        </script>
      @endif

      <!-- Error Messages -->
      @if($errors->any())
        <div id="error-msg" class="bg-red-100 text-red-700 p-3 rounded mb-4">
          <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        <script>
          setTimeout(() => {
            const msg = document.getElementById('error-msg');
            if (msg) msg.remove();
          }, 5000);
        </script>
      @endif

      <!-- Name -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Name</label>
        <input type="text" name="name" value="{{ Auth::user()->name }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-teal-500 focus:border-teal-500">
      </div>

      <!-- Email -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Email</label>
        <input type="email" name="email" value="{{ Auth::user()->email }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-teal-500 focus:border-teal-500">
      </div>

      <!-- Password -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Password</label>
        <input type="password" name="password" placeholder="New password"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-teal-500 focus:border-teal-500">
      </div>

      <!-- Confirm Password -->
      <div>
        <label class="block text-gray-700 font-medium mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm password"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-teal-500 focus:border-teal-500">
      </div>

      <!-- Action Buttons -->
      <div class="flex justify-end gap-3 mt-6">
        <!-- Cancel redirects back to Dashboard -->
        <button type="button"
                onclick="document.getElementById('profile').classList.add('hidden'); document.getElementById('dashboard').classList.remove('hidden');"
                class="bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 transition">
          Cancel
        </button>
        <button type="submit"
                class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700 transition">
          Save Changes
        </button>
      </div>
    </form>
  </div>
</section>

<!-- My Bookings Section -->
<section id="bookings" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">My Bookings</h2>

    @if(session('success'))
      <div id="success-msg" class="bg-green-100 text-green-700 p-3 rounded mb-4">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
      </div>
      <script>
        setTimeout(() => {
          const msg = document.getElementById('success-msg');
          if (msg) { msg.remove(); }
        }, 3000);
      </script>
    @endif

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 text-left">Package</th>
            <th class="px-4 py-2 text-left">Duration</th>
            <th class="px-4 py-2 text-left">Travelers</th>
            <th class="px-4 py-2 text-left">Booking Date</th>
            <th class="px-4 py-2 text-left">Status</th>
            <th class="px-4 py-2 text-left">Amount</th>
            <th class="px-4 py-2 text-left">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($bookings as $booking)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-2">{{ $booking->package->name }}</td>
                <td class="px-4 py-2">{{ $booking->package->duration }}</td>
                <td class="px-4 py-2">{{ $booking->adults + $booking->children }}</td>
                <td class="px-4 py-2">{{ $booking->booking_date }}</td>
                {{-- <td class="px-4 py-2">
                    @if($booking->status === 'paid')
                        <span class="text-green-600">Paid</span>
                    @elseif($booking->status === 'pending')
                        <span class="text-yellow-600">Pending</span>
                    @else
                        <span class="text-red-600">Cancelled</span>
                    @endif
                </td> --}}
                <td class="px-4 py-2">
                    @if($booking->status === \App\Models\Booking::STATUS_PAID)
                        <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-xs">Paid</span>
                    @elseif($booking->status === \App\Models\Booking::STATUS_REFUNDED)
                        <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">Refunded</span>
                    @elseif($booking->status === \App\Models\Booking::STATUS_CANCELLED)
                        <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs">Cancelled</span>
                    @else
                        <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded text-xs">Pending</span>
                    @endif
                </td>
                <td class="px-4 py-2">NPR {{ number_format($booking->final_amount, 2) }}</td>
                {{-- <td class="px-4 py-2 flex gap-2">
                    <a href="{{ route('bookings.show', $booking->id) }}"
                    class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                    View
                    </a>
                    <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                            Cancel
                        </button>
                    </form>
                </td> --}}
                {{-- <td class="px-4 py-2 flex gap-2">
                    <a href="{{ route('bookings.show', $booking->id) }}"
                    class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                    View
                    </a>

                    @if(!in_array($booking->status, [
                        \App\Models\Booking::STATUS_CANCELLED,
                        \App\Models\Booking::STATUS_REFUNDED
                    ]))

                    <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                            Cancel
                        </button>
                    </form>
                @endif
            </td> --}}
            <td class="px-4 py-2 flex gap-2">
    <a href="{{ route('bookings.show', $booking->id) }}"
       class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
       View
    </a>

    @if(!in_array($booking->status, [
        \App\Models\Booking::STATUS_CANCELLED,
        \App\Models\Booking::STATUS_REFUNDED
    ]))
        <!-- Cancel button triggers modal -->
        <button type="button"
                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
                onclick="openCancelModal({{ $booking->id }})">
            Cancel
        </button>
    @endif
</td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <!-- Pagination -->
      <div class="mt-4">
        {{ $bookings->links() }}
      </div>
    </div>
  </div>
</section>

<!-- Cancel Modal -->
<div id="cancelModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
  <div class="bg-white rounded-lg shadow-lg p-6 w-96">
    <h2 class="text-lg font-semibold mb-4">Cancel Booking</h2>

    <form id="cancelForm" method="POST">
      @csrf
      @method('PATCH')

      <label class="block mb-2 text-sm font-medium">Reason for cancellation</label>
      <select name="reason" id="reason" class="w-full border rounded px-3 py-2 mb-3">
        <option value="Change of plans">Change of plans</option>
        <option value="Found cheaper option">Found cheaper option</option>
        <option value="Health issues">Health issues</option>
        <option value="Other">Other</option>
      </select>

      <textarea name="custom_reason" id="custom_reason"
                placeholder="Please specify..."
                class="w-full border rounded px-3 py-2 mb-3 hidden"></textarea>

      <div class="flex justify-end space-x-2">
        <button type="button" onclick="closeCancelModal()"
                class="bg-gray-200 px-3 py-1 rounded">Close</button>
        <button type="submit"
                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
          Confirm Cancel
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openCancelModal(bookingId) {
    const modal = document.getElementById('cancelModal');
    const form = document.getElementById('cancelForm');
    form.action = `/bookings/${bookingId}/cancel`; // matches your route
    modal.classList.remove('hidden');
}

function closeCancelModal() {
    document.getElementById('cancelModal').classList.add('hidden');
}

// Show textarea if "Other" selected
document.getElementById('reason').addEventListener('change', function() {
    const customReason = document.getElementById('custom_reason');
    if (this.value === 'Other') {
        customReason.classList.remove('hidden');
    } else {
        customReason.classList.add('hidden');
    }
});
</script>

<section id="refunds" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Refunds History</h2>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
          <tr>
            <th class="px-4 py-2">Refund ID</th>
            <th class="px-4 py-2">Booking</th>
            <th class="px-4 py-2">Package</th>
            <th class="px-4 py-2">Amount</th>
            <th class="px-4 py-2">Status</th>
            <th class="px-4 py-2">Reason</th>
            <th class="px-4 py-2">Date</th>
          </tr>
        </thead>
        <tbody>
          @forelse($refunds as $refund)
            <tr class="border-t hover:bg-gray-50">
              <td class="px-4 py-2">{{ $refund->id }}</td>
              <td class="px-4 py-2">{{ $refund->booking_id }}</td>
              <td class="px-4 py-2">{{ $refund->booking->package->name ?? 'N/A' }}</td>
              <td class="px-4 py-2">NPR {{ number_format($refund->amount, 2) }}</td>
              <td class="px-4 py-2">
                @if($refund->status === 'success')
                  <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">Refunded</span>
                @else
                  <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs">Failed</span>
                @endif
              </td>
              <td class="px-4 py-2">{{ $refund->reason ?? 'N/A' }}</td>
              <td class="px-4 py-2">{{ $refund->created_at->format('Y-m-d') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                No refunds found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $refunds->links() }}
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.nav-link');
    const sections = document.querySelectorAll('main section');

    // Get active section from Laravel session
    const activeSection = @json(session('activeSection', 'dashboard'));

    // Hide all sections
    sections.forEach(sec => sec.classList.add('hidden'));

    // Show the active section
    document.getElementById(activeSection).classList.remove('hidden');

    // Highlight the correct nav link
    links.forEach(l => {
      l.classList.remove('bg-teal-500','text-white');
      if (l.getAttribute('data-section') === activeSection) {
        l.classList.add('bg-teal-500','text-white');
      }
    });
  });
</script>

<!-- Wishlist Section -->
<section id="wishlist" class="{{ session('activeSection') === 'wishlist' ? '' : 'hidden' }}">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">My Wishlist</h2>

    @if(session('success'))
      <div id="success-msg" class="bg-green-100 text-green-700 p-3 rounded mb-4">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
      </div>
      <script>
        setTimeout(() => {
          const msg = document.getElementById('success-msg');
          if (msg) { msg.remove(); }
        }, 3000);
      </script>
    @endif

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 text-left">Package</th>
            <th class="px-4 py-2 text-left">Duration</th>
            <th class="px-4 py-2 text-left">Price</th>
            <th class="px-4 py-2 text-left">Added On</th>
            <th class="px-4 py-2 text-left">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($wishlist as $item)
            <tr class="border-t hover:bg-gray-50">
              <td class="px-4 py-2">{{ $item->package->name }}</td>
              <td class="px-4 py-2">{{ $item->package->duration }}</td>
              <td class="px-4 py-2">NPR {{ number_format($item->package->price, 2) }}</td>
              <td class="px-4 py-2">{{ $item->created_at->format('Y-m-d') }}</td>
              <td class="px-4 py-2 flex gap-2">
                <a href="{{ route('packages.show', $item->package->id) }}"
                   class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                  View
                </a>
                <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                          class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                    Remove
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <!-- Pagination -->
      <div class="mt-4">
        {{ $wishlist->links() }}
      </div>
    </div>
  </div>
</section>

<!-- Reviews Section -->
<section id="reviews" class="{{ session('activeSection') === 'reviews' ? '' : 'hidden' }}">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">My Reviews</h2>

    @if(session('success'))
      <div id="success-msg" class="bg-green-100 text-green-700 p-3 rounded mb-4">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
      </div>
      <script>
        setTimeout(() => {
          const msg = document.getElementById('success-msg');
          if (msg) { msg.remove(); }
        }, 3000);
      </script>
    @endif

    {{-- Inline edit form if a review is being edited --}}
    @if(session('reviewToEdit'))
      @php $review = session('reviewToEdit'); @endphp
      <div class="mb-6 bg-gray-50 p-4 rounded">
        <h3 class="text-lg font-semibold mb-2">Edit Review</h3>
        <form action="{{ route('reviews.update', $review->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-4">
            <label for="rating" class="block font-medium">Rating</label>
            <select id="rating" name="rating" class="border rounded w-full p-2">
              @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ $review->rating == $i ? 'selected' : '' }}>
                  {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                </option>
              @endfor
            </select>
          </div>

          <div class="mb-4">
            <label for="comment" class="block font-medium">Comment</label>
            <textarea id="comment" name="comment" rows="4"
                      class="border rounded w-full p-2">{{ old('comment', $review->comment) }}</textarea>
          </div>

          <button type="submit"
                  class="bg-teal-500 text-white px-4 py-2 rounded hover:bg-teal-600">
            Update Review
          </button>
        </form>
      </div>
    @endif

    {{-- Reviews table --}}
    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 text-left">Package</th>
            <th class="px-4 py-2 text-left">Rating</th>
            <th class="px-4 py-2 text-left">Comment</th>
            <th class="px-4 py-2 text-left">Date</th>
            <th class="px-4 py-2 text-left">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($reviews as $review)
            <tr class="border-t hover:bg-gray-50">
              <td class="px-4 py-2">{{ $review->package->name }}</td>
              <td class="px-4 py-2">
                @for($i = 1; $i <= 5; $i++)
                  <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-500' : 'text-gray-300' }}"></i>
                @endfor
              </td>
              <td class="px-4 py-2">{{ $review->comment }}</td>
              <td class="px-4 py-2">{{ $review->created_at->format('Y-m-d') }}</td>
              <td class="px-4 py-2 flex gap-2">
                <a href="{{ route('reviews.edit', $review->id) }}"
                   class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                  Edit
                </a>
                <form action="{{ route('reviews.destroy', $review->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit"
                          class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div class="mt-4">
        {{ $reviews->links() }}
      </div>
    </div>
  </div>
</section>

<!-- Payments Section -->
<section id="payments" class="{{ session('activeSection') === 'payments' ? '' : 'hidden' }}">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">My Payments</h2>

    @if(session('success'))
      <div id="success-msg" class="bg-green-100 text-green-700 p-3 rounded mb-4">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
      </div>
      <script>
        setTimeout(() => {
          const msg = document.getElementById('success-msg');
          if (msg) { msg.remove(); }
        }, 3000);
      </script>
    @endif

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 text-left">Package</th>
            <th class="px-4 py-2 text-left">Booking Date</th>
            <th class="px-4 py-2 text-left">Amount</th>
            <th class="px-4 py-2 text-left">Paid</th>
            <th class="px-4 py-2 text-left">Remaining</th>
            <th class="px-4 py-2 text-left">Gateway</th>
            <th class="px-4 py-2 text-left">Transaction ID</th>
            <th class="px-4 py-2 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($bookings as $booking)
            <tr class="border-t hover:bg-gray-50">
              <td class="px-4 py-2">{{ $booking->package->name }}</td>
              <td class="px-4 py-2">{{ $booking->booking_date }}</td>
              <td class="px-4 py-2">NPR {{ number_format($booking->final_amount, 2) }}</td>
              <td class="px-4 py-2">NPR {{ number_format($booking->paid_amount, 2) }}</td>
              <td class="px-4 py-2">NPR {{ number_format($booking->remaining_amount, 2) }}</td>
              <td class="px-4 py-2">{{ $booking->payment_gateway }}</td>
              <td class="px-4 py-2">{{ $booking->transaction_id }}</td>
              <td class="px-4 py-2">
                @if($booking->status === 'paid')
                  <span class="text-green-600">Paid</span>
                @elseif($booking->status === 'pending')
                  <span class="text-yellow-600">Pending</span>
                @else
                  <span class="text-red-600">Cancelled</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <!-- Pagination -->
      <div class="mt-4">
        {{ $bookings->links() }}
      </div>
    </div>
  </div>
</section>

   <!-- js -->
    <script src = "{{asset('js/admin-dash.js')}}"></script>
</body>
</html>

