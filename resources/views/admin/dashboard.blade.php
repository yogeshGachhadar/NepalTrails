<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NepalTrails Admin Dashboard</title>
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
  <a href="#" data-section="traveler" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-user mr-2"></i> Traveler
  </a>
  <a href="#" data-section="agencies" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-building mr-2"></i> Travel Agencies
  </a>
  <a href="#" data-section="bookings" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-calendar-check mr-2"></i> Bookings History
  </a>
  <a href="#" data-section="payments" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-credit-card mr-2"></i> Payment History
  </a>
  <a href="#" data-section="refunds" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-undo-alt mr-2"></i> Refunds
  </a>
</nav>
  <div class="p-4 border-t border-gray-700">
    <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit"
            class="flex items-center p-2 rounded hover:bg-red-600 hover:text-white transition-colors duration-300 ease-in-out w-full text-left">
      <i class="fas fa-sign-out-alt mr-2"></i> Logout
    </button>
  </form>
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
    <h1 class="text-xl font-semibold">Admin Dashboard</h1>
    <p class="text-gray-600 text-sm mt-2 flex items-center space-x-2">
      <i class="fas fa-hand-paper text-teal-500"></i>
      <span>Welcome back, {{ Auth::user()->name }}</span>
    </p>
  </div>

  <div class="relative">
    <button id="profileBtn" class="flex items-center space-x-2 bg-gray-100 px-3 py-2 rounded hover:bg-gray-200">
      <i class="fas fa-user-circle text-gray-700 text-xl"></i>
      <span class="text-gray-700">Admin</span>
      <i class="fas fa-chevron-down text-gray-500 text-sm"></i>
    </button>


    <!-- Dropdown -->
    <ul id="profileMenu" class="absolute right-0 mt-2 w-40 bg-white shadow-lg rounded hidden">
  <li>
    <!-- Profile Link -->
    <a href="#"
       class="block px-4 py-2 hover:bg-teal-500 hover:text-white nav-link"
       data-section="profile">
        <i class="fas fa-id-badge mr-2"></i> Profile
    </a>
  </li>

  <li>
    <!-- Logout Button -->
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit"
              class="w-full text-left block px-4 py-2 hover:bg-teal-500 hover:text-white transition">
        <i class="fas fa-right-from-bracket mr-2"></i> Logout
      </button>
    </form>
  </li>
</ul>
  </div>
</div>

  <!-- Dashboard Section -->
  <section id="dashboard">
    <!-- Cards -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">

    <!-- Travelers -->
    <div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition">
      <div>
        <h3 class="text-gray-500 text-sm">Total Travelers</h3>
        <p class="text-2xl font-bold text-gray-800">{{ $totalTravelers }}</p>
      </div>
      <i class="fas fa-users text-blue-500 text-2xl"></i>
    </div>

    <!-- Travel Agencies -->
    <div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition">
      <div>
        <h3 class="text-gray-500 text-sm">Travel Agencies</h3>
        <p class="text-2xl font-bold text-gray-800">{{ $totalAgencies }}</p>
      </div>
      <i class="fas fa-building text-green-500 text-2xl"></i>
    </div>

    <!-- Bookings -->
    <div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition-shadow duration-300 ease-in-out">
      <div>
        <h3 class="text-gray-500 text-sm">Bookings</h3>
        <p class="text-2xl font-bold text-gray-800">{{ $totalBookings }}</p>
      </div>
      <i class="fas fa-calendar-check text-purple-500 text-2xl"></i>
    </div>

      <!-- Payments -->
    <div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition-shadow duration-300 ease-in-out">
      <div>
        <h3 class="text-gray-500 text-sm">Payments</h3>
        <p class="text-2xl font-bold text-gray-800">NPR {{ number_format($totalPayments, 0) }}</p>
      </div>
      <i class="fas fa-credit-card text-teal-500 text-2xl"></i>
    </div>


    </div>

    <!-- Recent Bookings Table -->
    {{-- <div class="bg-white shadow rounded overflow-hidden">
      <div class="flex justify-between items-center p-4 border-b">
        <h3 class="font-semibold text-gray-700">Recent Bookings</h3>
        <a href="#" class="bg-teal-500 text-white px-3 py-1 rounded hover:bg-teal-600">
          <i class="fas fa-plus mr-1"></i> Add Booking
        </a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left min-w-[600px]">
          <thead class="bg-gray-100 text-gray-600">
            <tr>
              <th class="px-4 py-2">#</th>
              <th class="px-4 py-2">Traveler</th>
              <th class="px-4 py-2">Destination</th>
              <th class="px-4 py-2">Package</th>
              <th class="px-4 py-2">Status</th>
              <th class="px-4 py-2">Date</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-t">
              <td class="px-4 py-2">1023</td>
              <td class="px-4 py-2">Sajjan Rai</td>
              <td class="px-4 py-2">Bandipur</td>
              <td class="px-4 py-2">Weekend Getaway</td>
              <td class="px-4 py-2"><span class="bg-green-100 text-green-600 px-2 py-1 rounded text-sm">Confirmed</span></td>
              <td class="px-4 py-2">2025-12-12</td>
            </tr>
            <!-- more rows -->
          </tbody>
        </table>
      </div>
    </div> --}}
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
        <!-- Cancel redirects to Dashboard -->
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

  <!-- Traveler Section -->
<section id="traveler" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Traveler Details</h2>

    @if(session('success'))
      <div id="success-msg" class="bg-green-100 text-green-700 p-3 rounded mb-4">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
      </div>
      <script>
        setTimeout(() => {
          const msg = document.getElementById('success-msg');
          if (msg) { msg.remove(); }
        }, 3000); // disappears after 3 seconds
      </script>
    @endif

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-2 text-left">Name</th>
            <th class="px-4 py-2 text-left">Email</th>
            <th class="px-4 py-2 text-left">Action</th>
          </tr>
        </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $user->name }}</td>
                    <td class="px-4 py-2">{{ $user->email }}</td>
                    <td class="px-4 py-2">
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">
                            Delete
                        </button>
                        </form>
                    </td>
                    </tr>
                @endforeach
            </tbody>
      </table>
      <!-- pagination -->
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
  </div>
</section>

<!-- Agencies Section -->
<section id="agencies" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Travel Agencies</h2>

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
                <th class="px-4 py-2 text-left">Name</th>
                <th class="px-4 py-2 text-left">Email</th>
                <th class="px-4 py-2 text-left">Status</th>
                <th class="px-4 py-2 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($agencies as $agency)
            <tr class="border-t hover:bg-gray-50">
            <td class="px-4 py-2">{{ $agency->name }}</td>
            <td class="px-4 py-2">{{ $agency->email }}</td>
            <td class="px-4 py-2">
                @if($agency->is_approved)
                <span class="text-green-600">Approved</span>
                @else
                <span class="text-yellow-600">Pending</span>
                @endif
            </td>
            <td class="px-4 py-2 flex gap-2">
                @if(!$agency->is_approved)
                <form action="{{ route('admin.agencies.approve', $agency->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded">
                    Approve
                    </button>
                </form>
                @endif
                <form action="{{ route('admin.agencies.destroy', $agency->id) }}" method="POST"
                    onsubmit="return confirm('Delete {{ $agency->name }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">Delete</button>
                </form>
            </td>
            </tr>
        @endforeach
        </tbody>
      </table>
        <!-- pagination -->
        <div class="mt-4">
            {{ $agencies->links() }}
        </div>
    </div>
  </div>
</section>

<section id="bookings" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Bookings History</h2>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
          <tr>
            <th class="px-4 py-2">Booking ID</th>
            <th class="px-4 py-2">Traveler</th>
            <th class="px-4 py-2">Agency</th>
            <th class="px-4 py-2">Destination</th>
            <th class="px-4 py-2">Package</th>
            <th class="px-4 py-2">Status</th>
            <th class="px-4 py-2">Booking Date</th>
            <th class="px-4 py-2">Amount</th>
            <th class="px-4 py-2">Payment Option</th>
          </tr>
        </thead>
        <tbody>
          @forelse($bookings as $booking)
            <tr class="border-t">
              <td class="px-4 py-2">{{ $booking->id }}</td>
              <td class="px-4 py-2">{{ $booking->user->name }}</td>
              <td class="px-4 py-2">{{ $booking->package->agency->name ?? 'N/A' }}</td>
              <td class="px-4 py-2">{{ $booking->package->location ?? 'N/A' }}</td>
              <td class="px-4 py-2">{{ $booking->package->name }}</td>
              <td class="px-4 py-2">
                @if($booking->status === \App\Models\Booking::STATUS_PENDING)
                  <span class="bg-yellow-100 text-yellow-600 px-2 py-1 rounded text-xs">Pending</span>
                @elseif($booking->status === \App\Models\Booking::STATUS_PAID)
                  <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-xs">Confirmed</span>
                @elseif($booking->status === \App\Models\Booking::STATUS_CANCELLED)
                  <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs">Cancelled</span>
                @elseif($booking->status === \App\Models\Booking::STATUS_REFUNDED)
                  <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">Refunded</span>
                @endif
              </td>
              <td class="px-4 py-2">{{ $booking->booking_date }}</td>
              <td class="px-4 py-2">NPR {{ number_format($booking->final_amount, 0) }}</td>
              <td class="px-4 py-2">{{ ucfirst($booking->payment_option) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="px-4 py-6 text-center text-gray-500">
                No bookings found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</section>

<section id="payments" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Payment History</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @forelse($bookings as $booking)
        <div class="p-4 border rounded
          @if($booking->status === \App\Models\Booking::STATUS_PAID) bg-green-50
          @elseif($booking->status === \App\Models\Booking::STATUS_PENDING) bg-yellow-50
          @elseif($booking->status === \App\Models\Booking::STATUS_CANCELLED) bg-red-50
          @elseif($booking->status === \App\Models\Booking::STATUS_REFUNDED) bg-blue-50
          @endif">

          <h3 class="font-semibold">Payment #{{ $booking->id }}</h3>
          <p>Traveler: {{ $booking->user->name }}</p>
          <p>Package: {{ $booking->package->name }}</p>
          <p>Amount: NPR {{ number_format($booking->final_amount, 0) }}</p>
          <p>
            Status:
            @if($booking->status === \App\Models\Booking::STATUS_PAID)
              <span class="text-green-600">Paid</span>
            @elseif($booking->status === \App\Models\Booking::STATUS_PENDING)
              <span class="text-yellow-600">Pending</span>
            @elseif($booking->status === \App\Models\Booking::STATUS_CANCELLED)
              <span class="text-red-600">Cancelled</span>
            @elseif($booking->status === \App\Models\Booking::STATUS_REFUNDED)
              <span class="text-blue-600">Refunded</span>
            @endif
          </p>
          <p>Payment Option: {{ ucfirst($booking->payment_option) }}</p>
          <p>Date: {{ $booking->booking_date }}</p>
        </div>
      @empty
        <p class="text-gray-500">No payments found.</p>
      @endforelse
    </div>
  </div>
</section>


<!-- Refunds Section -->
<section id="refunds" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Refunds History</h2>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
          <tr>
            <th class="px-4 py-2">Refund ID</th>
            <th class="px-4 py-2">Booking ID</th>
            <th class="px-4 py-2">Traveler</th>
            <th class="px-4 py-2">Package</th>
            <th class="px-4 py-2">Amount</th>
            <th class="px-4 py-2">Status</th>
            <th class="px-4 py-2">Reason</th>
            <th class="px-4 py-2">Date</th>
          </tr>
        </thead>
        <tbody>
          @forelse($refunds as $refund)
            <tr class="border-t">
              <td class="px-4 py-2">{{ $refund->id }}</td>
              <td class="px-4 py-2">{{ $refund->booking_id }}</td>
              <td class="px-4 py-2">{{ $refund->booking->user->name ?? 'N/A' }}</td>
              <td class="px-4 py-2">{{ $refund->booking->package->name ?? 'N/A' }}</td>
              <td class="px-4 py-2">NPR {{ number_format($refund->amount, 2) }}</td>
              <td class="px-4 py-2">
                @if($refund->status === 'success')
                        <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">Refunded</span>
                    @else
                        <span class="bg-red-100 text-red-600 px-2 py-1 rounded text-xs">Failed</span>
                    @endif
            </td>
              <td class="px-4 py-2">{{ $refund->reason }}</td>
              <td class="px-4 py-2">{{ $refund->created_at->format('Y-m-d H:i') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                No refunds found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
      {{ $refunds->links() }}
    </div>
  </div>
</section>
<!-- End Refunds Section -->
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        @if(session('activeSection'))
            const target = "{{ session('activeSection') }}";
            const sections = document.querySelectorAll('main section');
            const links = document.querySelectorAll('.nav-link');

            // Hide all
            sections.forEach(sec => sec.classList.add('hidden'));

            // Show target
            document.getElementById(target).classList.remove('hidden');

            // Highlight link
            links.forEach(l => {
                l.classList.remove('bg-teal-500','text-white');
                if (l.getAttribute('data-section') === target) {
                    l.classList.add('bg-teal-500','text-white');
                }
            });
        @endif
    });
</script>

   <!-- js -->
    <script src = "{{asset('js/admin-dash.js')}}"></script>
</body>
</html>
