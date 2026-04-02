<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>NepalTrails Agency Dashboard</title>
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
  <a href="#" data-section="packages" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-suitcase-rolling mr-2"></i> Tour Packages
  </a>
  <a href="#" data-section="bookings" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-calendar-check mr-2"></i> Bookings
  </a>
  <a href="#" data-section="reviews" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-star mr-2"></i> Reviews
  </a>
  <a href="#" data-section="promos" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-tags mr-2"></i> Promo Codes
</a>
  <a href="#" data-section="payments" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-credit-card mr-2"></i> Payment History
  </a>
   <a href="#" data-section="refunds" class="nav-link flex items-center p-2 rounded ...">
    <i class="fas fa-undo-alt mr-2"></i> Refunds
  </a>
   <a href="{{ route('chatify') }}" data-section="chat" class="nav-link flex items-center p-2 rounded hover:bg-gray-800">
    <i class="fas fa-comments mr-2"></i> Live Chat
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
    <h1 class="text-xl font-semibold">Travel Agency Dashboard</h1>
    <p class="text-gray-600 text-sm mt-2 flex items-center space-x-2">
      <i class="fas fa-hand-paper text-teal-500"></i>
      <span>Welcome back, {{ Auth::user()->name }}</span>
    </p>
  </div>

  <div class="relative">
    <button id="profileBtn" class="flex items-center space-x-2 bg-gray-100 px-3 py-2 rounded hover:bg-gray-200">
      <i class="fas fa-user-circle text-gray-700 text-xl"></i>
      <span class="text-gray-700">Agency</span>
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
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-6">

    <!-- Tour Packages -->
     <div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition">
      <div>
        <h3 class="text-gray-500 text-sm">Tour Packages</h3>
        <p class="text-2xl font-bold text-gray-800">{{ $totalPackages }}</p>
      </div>
      <i class="fas fa-suitcase-rolling text-blue-500 text-2xl"></i>
    </div>

     <!-- Bookings -->
    <div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition-shadow duration-300 ease-in-out">
      <div>
        <h3 class="text-gray-500 text-sm">Bookings</h3>
        <p class="text-2xl font-bold text-gray-800">{{ $totalBookings }}</p>
      </div>
      <i class="fas fa-calendar-check text-purple-500 text-2xl"></i>
    </div>

    <!-- Reviews -->
    <div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition">
      <div>
        <h3 class="text-gray-500 text-sm">Reviews</h3>
        <p class="text-2xl font-bold text-gray-800">{{ $totalReviews }}</p>
      </div>
      <i class="fas fa-star text-yellow-500 text-2xl"></i>
    </div>

    <!-- Promo Codes -->
    <div class="bg-white shadow rounded p-4 flex justify-between items-center hover:shadow-lg transition">
    <div>
        <h3 class="text-gray-500 text-sm">Promo Codes</h3>
        <p class="text-2xl font-bold text-gray-800">{{ $totalPromos }}</p>
    </div>
    <i class="fas fa-tags text-pink-500 text-2xl"></i>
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

<!-- Promo Codes Section -->
{{-- <section id="promos" class="{{ session('activeSection') === 'promos' ? '' : 'hidden' }}">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Manage Promo Codes</h2>

    @if(session('success') && session('activeSection') === 'promos')
        <div id="promo-success" class="mb-4 p-3 rounded bg-green-100 border border-green-300 text-green-800">
            {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('promo-success');
                if (el) {
                    el.style.transition = 'opacity 0.5s ease';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 500);
                }
            }, 4000);
        </script>
    @endif

    <!-- Add Promo Form -->
    <form action="{{ route('promos.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Promo Code -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Promo Code</label>
            <input type="text" name="code" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                   placeholder="e.g. EVEREST10">
        </div>

        <!-- Discount Type -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Discount Type</label>
            <select name="discount_type" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600">
                <option value="percent">Percentage (%)</option>
                <option value="fixed">Fixed Amount (Nrs)</option>
            </select>
        </div>

        <!-- Discount Value -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Discount Value</label>
            <input type="number" name="discount_value" step="0.01" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                   placeholder="e.g. 10 for 10% or 500 for Nrs 500">
        </div>

        <!-- Package Selection -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Select Package</label>
            <select name="package_id" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600">
                @foreach($packages as $package)
                    <option value="{{ $package->id }}">{{ $package->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Expiry Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Expiry Date</label>
            <input type="date" name="expiry_date"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600">
        </div>

        <!-- Usage Limit -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Usage Limit (optional)</label>
            <input type="number" name="usage_limit" min="1"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                   placeholder="e.g. 100">
        </div>

        <!-- Submit -->
        <button type="submit"
                class="w-full bg-teal-600 text-white px-6 py-2 rounded-lg font-semibold shadow hover:bg-teal-700 transition">
            Save Promo Code
        </button>
    </form>

    <!-- List Existing Promos -->
    <h3 class="text-lg font-semibold text-gray-800 mt-6 mb-2">Your Promo Codes</h3>
    <table class="w-full border border-gray-200 rounded-lg text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 text-left">Code</th>
                <th class="p-2 text-left">Type</th>
                <th class="p-2 text-left">Value</th>
                <th class="p-2 text-left">Package</th>
                <th class="p-2 text-left">Expiry</th>
                <th class="p-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($promos as $promo)
            <tr class="border-t">
                <td class="p-2">{{ $promo->code }}</td>
                <td class="p-2">{{ ucfirst($promo->discount_type) }}</td>
                <td class="p-2">
                    {{ $promo->discount_type === 'percent' ? $promo->discount_value.'%' : 'Nrs '.$promo->discount_value }}
                </td>
                <td class="p-2">{{ $promo->package->name }}</td>
                <td class="p-2">{{ $promo->expiry_date ?? 'No expiry' }}</td>
                <td class="p-2 flex gap-2">
                    <!-- Inline Edit Trigger -->
                    <button type="button" onclick="document.getElementById('edit-{{ $promo->id }}').classList.toggle('hidden')"
                            class="text-blue-600 hover:underline">Edit</button>

                    <!-- Delete -->
                    <form action="{{ route('promos.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Delete this promo?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>

            <!-- Inline Edit Form -->
            <tr id="edit-{{ $promo->id }}" class="hidden bg-gray-50">
                <td colspan="6" class="p-4">
                    <form action="{{ route('promos.update', $promo->id) }}" method="POST" class="space-y-3">
                        @csrf @method('PUT')

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Discount Type</label>
                            <select name="discount_type" required class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="percent" {{ $promo->discount_type === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                                <option value="fixed" {{ $promo->discount_type === 'fixed' ? 'selected' : '' }}>Fixed Amount (Nrs)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Discount Value</label>
                            <input type="number" name="discount_value" step="0.01" value="{{ $promo->discount_value }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Expiry Date</label>
                            <input type="date" name="expiry_date" value="{{ $promo->expiry_date }}"
                                   class="mt-1 block w-full rounded-md border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Usage Limit</label>
                            <input type="number" name="usage_limit" value="{{ $promo->usage_limit }}"
                                   class="mt-1 block w-full rounded-md border-gray-300">
                        </div>

                        <button type="submit"
                                class="bg-teal-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-teal-700 transition">
                            Update Promo
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
  </div>
</section> --}}

<section id="promos" class="{{ session('activeSection') === 'promos' ? '' : 'hidden' }}">
  <div class="bg-white shadow rounded-lg p-6 space-y-6">
    <h2 class="text-xl font-semibold">Manage Promo Codes</h2>

    <!-- Success Message -->
    @if(session('success') && session('activeSection') === 'promos')
        <div id="promo-success" class="p-4 rounded-lg bg-green-100 border border-green-300 text-green-800 font-medium flex items-center gap-2">
                {{ session('success') }}
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('promo-success');
                if (el) {
                    el.style.transition = 'opacity 0.5s ease';
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 500);
                }
            }, 4000);
        </script>
    @endif

    <!-- Toggle Button -->
    <button type="button"
            onclick="document.getElementById('promo-form').classList.toggle('hidden')"
            class="bg-teal-600 text-white px-4 py-2 rounded-lg font-semibold shadow hover:bg-teal-700 transition">
        + Add New Promo
    </button>

    <!-- Add Promo Form (hidden by default) -->
    <form id="promo-form" action="{{ route('promos.store') }}" method="POST" class="space-y-4 hidden">
        @csrf

        <!-- Promo Code -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Promo Code</label>
            <input type="text" name="code" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600"
                   placeholder="e.g. EVEREST10">
        </div>

        <!-- Discount Type -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Discount Type</label>
            <select name="discount_type" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
                <option value="percent">Percentage (%)</option>
                <option value="fixed">Fixed Amount (NPR)</option>
            </select>
        </div>

        <!-- Discount Value -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Discount Value</label>
            <input type="number" name="discount_value" step="0.01" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600"
                   placeholder="e.g. 10 for 10% or 500 for Nrs 500">
        </div>

        <!-- Package Selection -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Select Package</label>
            <select name="package_id" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
                @foreach($packages as $package)
                    <option value="{{ $package->id }}">{{ $package->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Expiry Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Expiry Date</label>
            <input type="date" name="expiry_date"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
        </div>

        <!-- Usage Limit -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Usage Limit (optional)</label>
            <input type="number" name="usage_limit" min="1"
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600"
                   placeholder="e.g. 100">
        </div>

        <!-- Submit -->
        <button type="submit"
                class="w-full bg-teal-600 text-white px-6 py-3 rounded-lg font-semibold shadow hover:bg-teal-700 transition">
            Save Promo Code
        </button>
    </form>

    <!-- Promo Codes Table (always visible) -->
    <div class="space-y-2">
      <h3 class="text-lg font-semibold text-gray-800">Your Promo Codes</h3>
      <table class="w-full border border-gray-200 rounded-lg text-sm">
          <thead class="bg-gray-100">
              <tr>
                  <th class="p-3 text-left">Code</th>
                  <th class="p-3 text-left">Type</th>
                  <th class="p-3 text-left">Value</th>
                  <th class="p-3 text-left">Package</th>
                  <th class="p-3 text-left">Expiry</th>
                  <th class="p-3 text-left">Actions</th>
              </tr>
          </thead>
          <tbody>
              @foreach($promos as $promo)
              <tr class="border-t">
                  <td class="p-3">{{ $promo->code }}</td>
                  <td class="p-3">{{ ucfirst($promo->discount_type) }}</td>
                  <td class="p-3">
                      {{ $promo->discount_type === 'percent' ? $promo->discount_value.'%' : 'NPR '.$promo->discount_value }}
                  </td>
                  <td class="p-3">{{ $promo->package->name }}</td>
                  <td class="p-3">{{ $promo->expiry_date ?? 'No expiry' }}</td>
                  <td class="p-3 flex gap-2">
                    <button type="button"
                            onclick="document.getElementById('edit-{{ $promo->id }}').classList.toggle('hidden')"
                            class="px-3 py-1 rounded-md text-sm font-medium bg-blue-500 text-white hover:bg-blue-600 transition">
                        Edit
                    </button>

                    <!-- Delete -->
                        <form action="{{ route('promos.destroy', $promo->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1 rounded-md text-sm font-medium bg-red-500 text-white hover:bg-red-600 transition">
                            Delete
                        </button>
                    </form>
                </td>
              </tr>

              <!-- Inline Edit Form -->
              <tr id="edit-{{ $promo->id }}" class="hidden bg-gray-50">
                    <td colspan="6" class="p-4">
                        <form action="{{ route('promos.update', $promo->id) }}" method="POST" class="space-y-4">
                            @csrf @method('PUT')

                            <!-- Discount Type -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Discount Type</label>
                                <select name="discount_type" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
                                    <option value="percent" {{ $promo->discount_type === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                                    <option value="fixed" {{ $promo->discount_type === 'fixed' ? 'selected' : '' }}>Fixed Amount (NPR)</option>
                                </select>
                            </div>

                            <!-- Discount Value -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Discount Value</label>
                                <input type="number" name="discount_value" step="0.01" value="{{ $promo->discount_value }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
                            </div>

                            <!-- Expiry Date -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Expiry Date</label>
                                <input type="date" name="expiry_date" value="{{ $promo->expiry_date }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
                            </div>

                            <!-- Usage Limit -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Usage Limit</label>
                                <input type="number" name="usage_limit" value="{{ $promo->usage_limit }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm px-3 py-2 focus:border-teal-600 focus:ring-teal-600">
                            </div>

                            <!-- Submit -->
                            <button type="submit"
                                    class="bg-teal-600 text-white px-5 py-2 rounded-lg font-semibold hover:bg-teal-700 transition">
                                Update Promo
                            </button>
                        </form>
                    </td>
                </tr>
              @endforeach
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

<!-- Tour Packages Section -->
<section id="packages" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Tour Packages</h2>

    <!-- Success Message -->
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

    <!-- Add Package Button -->
    <div class="mb-4">
      <button id="addPackageBtn"
              class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
        Add Package
      </button>
    </div>

    <!-- Add Package Form -->
    <div id="addPackageForm" class="hidden mb-6">
      <form action="{{ route('packages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        @if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
        <div>
            <label class="block text-sm font-medium mb-1">Image</label>
            <input type="file" name="image" class="w-full border rounded px-3 py-2">
        </div>

        <!-- Virtual Tour -->
        {{-- <div>
            <label class="block text-sm font-medium mb-1">360° Virtual Tour URL</label>
            <input type="url" name="virtual_tour" value="{{ old('virtual_tour') }}"
                class="w-full border rounded px-3 py-2" placeholder="https://...">
        </div> --}}

        {{-- <div class="form-group">
    <label for="panorama">Upload 360° Panorama</label>
    <input type="file" name="panorama" id="panorama" class="form-control" accept="image/*">
</div> --}}
<div class="form-group">
    <label for="panoramas">Upload 360° Panoramas</label>
    <input type="file" name="panoramas[]" id="panoramas" class="form-control" accept="image/*" multiple>
</div>

{{-- Titles for panoramas --}}
<div id="panorama-titles" class="mt-3">
    <p>You can add titles for each panorama after selecting files:</p>
</div>

<script>
    document.getElementById('panoramas').addEventListener('change', function(e) {
        const container = document.getElementById('panorama-titles');
        container.innerHTML = '';
        Array.from(e.target.files).forEach((file, index) => {
            container.innerHTML += `
                <div class="form-group">
                    <label>Title for ${file.name}</label>
                    <input type="text" name="panorama_titles[${index}]"
                           class="form-control"
                           value="Panorama ${index + 1}"
                           placeholder="e.g. Cityscape, Temple">
                </div>
            `;
        });
    });
</script>
        <div>
            <label class="block text-sm font-medium mb-1">Gallery Images</label>
            <input type="file" name="gallery_images[]" multiple
                class="w-full border rounded px-3 py-2">
        </div>

        <!-- Includes -->
        <div>
            <label class="block text-sm font-medium mb-1">Includes</label>
            <textarea name="includes" class="w-full border rounded px-3 py-2"
                    placeholder="Enter each include separated by commas or new lines">{{ old('includes') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
        </div>

        <div>
          <label class="block text-sm font-medium mb-1">Package Name</label>
          <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Location</label>
            <input type="text" name="location" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Duration</label>
            <input type="text" name="duration" class="w-full border rounded px-3 py-2" placeholder="e.g. 5 days / 4 nights">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">Price</label>
          <input type="number" name="price" class="w-full border rounded px-3 py-2" required>
        </div>

        <!-- Buttons row -->
        <div class="flex justify-end space-x-2">
          <button type="submit"
                  class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
            Save Package
          </button>
          <button type="button" id="cancelPackageBtn"
                  class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
            Cancel
          </button>
        </div>
      </form>
    </div>

    <!-- Packages Table -->
    <div class="overflow-x-auto">
  <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
    <thead class="bg-gray-100">
      <tr>
        <th class="px-4 py-2 text-left">Image</th>
        <th class="px-4 py-2 text-left">Package Name</th>
        <th class="px-4 py-2 text-left">Location</th>
        <th class="px-4 py-2 text-left">Duration</th>
        <th class="px-4 py-2 text-left">Price</th>
        <th class="px-4 py-2 text-left">Action</th>
      </tr>
    </thead>
<tbody>
  @foreach($packages as $package)
    <!-- Package row -->
    <tr class="border-t hover:bg-gray-50">
      <!-- Image -->
      <td class="px-4 py-2">
        @if($package->image)
          <img src="{{ asset('storage/' . $package->image) }}"
               alt="{{ $package->name }}"
               class="w-16 h-16 object-cover rounded">
        @else
          <span class="text-gray-400">No image</span>
        @endif
      </td>

      <!-- Name -->
      <td class="px-4 py-2">{{ $package->name }}</td>

      <!-- Location -->
      <td class="px-4 py-2">{{ $package->location ?? 'Not specified' }}</td>

       <!-- Duration -->
        <td class="px-4 py-2">{{ $package->duration ?? 'Not specified' }}</td>

      <!-- Price -->
      <td class="px-4 py-2">From NPR {{ number_format($package->price, 0) }}</td>

      <!-- Action -->
      <td class="px-4 py-2 flex space-x-2">
        <button type="button"
                onclick="toggleEditForm({{ $package->id }})"
                class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
          Edit
        </button>
        <form action="{{ route('packages.destroy', $package->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this package?');">
          @csrf
          @method('DELETE')
          <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
            Delete
          </button>
        </form>
      </td>
    </tr>

    <!-- Inline edit form row (hidden) -->
    <tr id="editForm-{{ $package->id }}" class="hidden bg-gray-50">
      <td colspan="5" class="px-4 py-4">
        <form action="{{ route('packages.update', $package->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
          @csrf
          @method('PUT')

           <!-- Validation Errors -->
      @if ($errors->any())
          <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif


         <!-- Existing image preview -->
<div class="mb-3">
    <label class="block text-sm font-medium mb-1">Current Image</label>
    @if($package->image)
    <img src="{{ asset('storage/' . $package->image) }}"
         alt="Current Image"
         class="w-48 h-auto rounded border">
@else
    <p class="text-gray-500">No image uploaded yet.</p>
@endif
</div>

<!-- Replace Image -->
<div>
    <label class="block text-sm font-medium mb-1">Replace Image</label>
    <input type="file" name="image" class="w-full border rounded px-3 py-2" accept="image/*">
</div>

{{-- Existing panoramas --}}
<div class="mt-3">
    <h5>Existing Panoramas</h5>
    @foreach($package->panoramas as $p)
        <div class="d-flex align-items-center justify-content-between mb-3 border p-2 rounded">
            <div class="d-flex align-items-start">
                <div class="me-3">
                    <img src="{{ asset($p->file_path) }}" alt="Panorama preview" style="max-width:200px;">
                </div>
                <div>
                    <label>Title for Panorama {{ $loop->iteration }}</label>
                    <input type="text" name="existing_panorama_titles[{{ $p->id }}]"
                           class="form-control"
                           value="{{ $p->title }}"
                           placeholder="e.g. Cityscape, Temple">
                </div>
            </div>

            <button type="button" class="btn btn-danger btn-sm"
                    onclick="removePanorama({{ $p->id }})">
                <i class="fa fa-trash"></i>
            </button>
        </div>
    @endforeach
</div>


<div class="form-group mt-4">
    <label for="panoramas">Upload New 360° Panoramas</label>
    <input type="file" name="panoramas[]" id="panoramas" class="form-control" accept="image/*" multiple>
</div>

{{-- Titles for new panoramas --}}
<div id="panorama-titles" class="mt-3"></div>

<script>
    // Handle new uploads
    document.getElementById('panoramas').addEventListener('change', function(e) {
        const container = document.getElementById('panorama-titles');
        container.innerHTML = '';
        Array.from(e.target.files).forEach((file, index) => {
            container.innerHTML += `
                <div class="d-flex align-items-center justify-content-between mb-2 border p-2 rounded">
                    <div class="flex-grow-1">
                        <label>Title for ${file.name}</label>
                        <input type="text" name="new_panorama_titles[${index}]"
                               class="form-control"
                               value="Panorama ${index + 1}"
                               placeholder="e.g. Cityscape, Temple">
                    </div>
                    <button type="button" class="btn btn-danger btn-sm">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            `;
        });
    });

    // Handle delete
    function removePanorama(id) {
        const block = event.target.closest('.d-flex');
        block.style.display = 'none';

        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'delete_panoramas[]';
        hidden.value = id;
        document.querySelector('form').appendChild(hidden);
    }
</script>

      <!-- Gallery Images -->
      <div>
        <label class="block text-sm font-medium mb-1">Gallery Images</label>
        <input type="file" name="gallery_images[]" multiple class="w-full border rounded px-3 py-2">
        @if(!empty($package->gallery_images))
  <div class="flex gap-2 mt-2">
    @foreach($package->gallery_images as $img)
      <img src="{{ asset('storage/' . $img) }}" class="w-16 h-16 object-cover rounded border">
    @endforeach
  </div>
@endif
      </div>

      {{-- <!-- Highlights -->
      <div>
  <label class="block text-sm font-medium mb-1">Highlights</label>
  <textarea name="highlights" class="w-full border rounded px-3 py-2"
            placeholder="Enter highlights separated by commas">
    {{ old('highlights', isset($package->highlights) ? implode(',', $package->highlights) : '') }}
  </textarea>
</div> --}}

{{-- <!-- Includes -->
    <div>
        <label class="block text-sm font-medium mb-1">Includes</label>
        <textarea name="includes" class="w-full border rounded px-3 py-2"
                placeholder="Enter each include separated by commas or new lines">
            {{ old('includes', isset($package->includes) ? implode(',', $package->includes) : '') }}
        </textarea>
    </div> --}}

    <!-- Includes -->
        <div>
            <label class="block text-sm font-medium mb-1">Includes</label>

            <textarea name="includes"
                    rows="5"
                    class="w-full border rounded px-3 py-2"
                    placeholder="Enter each include on a new line">
        {{ old('includes', is_array($package->includes) ? implode("\n", $package->includes) : '') }}
            </textarea>
        </div>

      <!-- Description -->
      <div>
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description" class="w-full border rounded px-3 py-2">{{ old('description', $package->description) }}</textarea>
      </div>


          <!-- Package Name -->
          <div>
            <label class="block text-sm font-medium mb-1">Package Name</label>
            <input type="text" name="name" value="{{ $package->name }}" class="w-full border rounded px-3 py-2" required>
          </div>

          <!-- Location -->
          <div>
            <label class="block text-sm font-medium mb-1">Location</label>
            <input type="text" name="location" value="{{ $package->location }}" class="w-full border rounded px-3 py-2" required>
          </div>

          <div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium mb-1">Latitude</label>
        <input type="text" name="latitude"
               value="{{ old('latitude', $package->latitude) }}"
               class="w-full border rounded px-3 py-2" placeholder="27.7172">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Longitude</label>
        <input type="text" name="longitude"
               value="{{ old('longitude', $package->longitude) }}"
               class="w-full border rounded px-3 py-2" placeholder="85.3240">
    </div>
</div>


            <div>
                <label class="block text-sm font-medium mb-1">Duration</label>
                <input type="text" name="duration" value="{{ $package->duration }}"
                    class="w-full border rounded px-3 py-2"
                    placeholder="e.g. 5 days / 4 nights">
            </div>

          <!-- Price -->
          <div>
            <label class="block text-sm font-medium mb-1">Price</label>
            <input type="number" name="price" value="{{ $package->price }}" class="w-full border rounded px-3 py-2" required>
          </div>

          <!-- Buttons -->
          <div class="flex justify-end space-x-2">
            <button type="submit" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">
              Save Changes
            </button>
            <button type="button" onclick="toggleEditForm({{ $package->id }})"
                    class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
              Cancel
            </button>
          </div>
        </form>
      </td>
    </tr>
  @endforeach
</tbody>
  </table>

  <div class="mt-4">
    {{ $packages->links() }}
  </div>
</div>
  </div>
</section>

<script>
function toggleEditForm(id) {
    const formRow = document.getElementById('editForm-' + id);
    formRow.classList.toggle('hidden');
}
</script>

<!-- Payments Section -->
<section id="payments" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Payment History</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @forelse($bookings as $booking)
        <div class="p-4 border rounded
          @if($booking->status === 'paid') bg-green-50
          @elseif($booking->status === 'pending') bg-yellow-50
          @elseif($booking->status === 'cancelled') bg-red-50
          @endif">

          <h3 class="font-semibold">Payment #{{ $booking->id }}</h3>
          <p>Traveler: {{ $booking->name }}</p>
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

<section id="bookings" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">My Bookings</h2>

    <div class="overflow-x-auto">
      <table class="min-w-full border border-gray-200 rounded-lg text-sm md:text-base">
        <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
          <tr>
            <th class="px-4 py-2">Booking ID</th>
            <th class="px-4 py-2">Traveler</th>
            <th class="px-4 py-2">Package</th>
            <th class="px-4 py-2">Destination</th>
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
              <td class="px-4 py-2">{{ $booking->name }}</td>
              <td class="px-4 py-2">{{ $booking->package->name }}</td>
              <td class="px-4 py-2">{{ $booking->package->location ?? 'N/A' }}</td>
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
              <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                No bookings found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</section>

<section id="reviews" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4">Traveler Reviews</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @forelse($reviews as $review)
        <div class="p-4 border rounded bg-gray-50">
          <h3 class="font-semibold">{{ $review->user->name ?? 'Anonymous' }}</h3>
          <p class="text-sm text-gray-500">Package: {{ $review->package->name }}</p>
          <p class="mt-2 text-gray-700">“{{ $review->comment }}”</p>

          <!-- Rating -->
          <div class="mt-2 flex items-center">
            @for($i = 1; $i <= 5; $i++)
              <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
            @endfor
          </div>

          <p class="mt-2 text-xs text-gray-500">Reviewed on {{ $review->created_at->format('Y-m-d') }}</p>
        </div>
      @empty
        <p class="text-gray-500">No reviews yet.</p>
      @endforelse
    </div>
  </div>
</section>

<section id="refunds" class="hidden">
  <div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl mb-4">Refunds</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @forelse($refunds as $refund)
        <div class="border rounded-lg p-4 shadow-sm hover:shadow-md transition">
          <div class="flex items-center justify-between mb-2">
            <span class="text-gray-800">
              Traveler: {{ $refund->booking->user->name }}
            </span>
            <span class="text-xs text-gray-500">
              {{ $refund->created_at->format('Y-m-d') }}
            </span>
          </div>

          <p class="text-gray-700 mb-2">
            Package: {{ $refund->booking->package->name ?? 'N/A' }}
          </p>

          <div class="flex items-center justify-between">
            <span class="text-sm text-gray-600">
              Amount: NPR {{ number_format($refund->amount, 2) }}
            </span>
            <span class="text-xs px-2 py-1 rounded
              {{ $refund->status === 'success' ? 'bg-blue-100 text-blue-600' : 'bg-red-100 text-red-600' }}">
              {{ $refund->status === 'success' ? 'Refunded' : 'Failed' }}
            </span>
          </div>

          <p class="mt-2 text-sm text-gray-500">
            Reason: {{ $refund->reason ?? 'N/A' }}
          </p>
        </div>
      @empty
        <p class="text-gray-500">No refunds found.</p>
      @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
      {{ $refunds->links() }}
    </div>
  </div>
</section>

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

// document.addEventListener('DOMContentLoaded', () => {
//   const addBtn = document.getElementById('addPackageBtn');
//   const form = document.getElementById('addPackageForm');
//   const cancelBtn = document.getElementById('cancelPackageBtn');

//   if (addBtn && form && cancelBtn) {
//     addBtn.addEventListener('click', () => {
//       form.classList.remove('hidden');
//     });

//     cancelBtn.addEventListener('click', () => {
//       form.classList.add('hidden');
//     });
//   }
// });
</script>

   <!-- js -->
    <script src = "{{asset('js/admin-dash.js')}}"></script>
</body>
</html>
