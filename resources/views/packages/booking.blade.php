<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Page</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans">

<div class="max-w-6xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- Booking Form -->
    <div class="md:col-span-2 bg-white p-6 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-6 text-teal-700">Complete Your Booking</h2>

        <form action="{{ route('packages.book', $package->id) }}" method="POST" class="space-y-6">
            @csrf

            <!-- Traveler Information -->
            <h3 class="font-semibold text-lg text-gray-800">Traveler Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Phone</label>
                <div class="flex gap-2">
                    <input type="text" name="country_code" value="+977" readonly
                        class="mt-1 block w-20 rounded-md border-gray-300 shadow-sm bg-gray-100 focus:border-teal-600 focus:ring-teal-600">
                    <input type="tel" name="phone" value="{{ Auth::user()->phone ?? '' }}" required
                        class="mt-1 block flex-1 rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600"
                        placeholder="Enter phone number">
                </div>
            </div>

            <!-- Booking Details -->
            <h3 class="font-semibold text-lg text-gray-800">Booking Details</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Number of Adults</label>
                    <input type="number" name="adults" min="1" value="1" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Number of Children</label>
                    <input type="number" name="children" min="0" value="0"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Promo Code</label>
                <select name="promo_code" id="promo_code"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600">
                    <option value="">-- Select Promo Code --</option>
                    @foreach($package->promos()->active()->get() as $promo)
                        <option value="{{ $promo->code }}">
                            {{ $promo->code }} —
                            {{ $promo->discount_type === 'percent' ? $promo->discount_value.'%' : 'NRP '.$promo->discount_value }} off
                        </option>
                    @endforeach
                </select>
                <p id="promo-feedback" class="text-sm mt-1"></p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Booking Date</label>
                    <input type="date" id="booking_date" name="booking_date" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Checkout Date</label>
                    <input type="date" id="checkout_date" name="checkout_date" readonly
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-teal-600 focus:ring-teal-600 bg-gray-100">
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const bookingInput = document.getElementById('booking_date');
                    const checkoutInput = document.getElementById('checkout_date');

                    // duration comes as free text, e.g. "5 days / 4 nights"
                    let durationString = "{{ $package->duration }}";

                    // Extract only the "days" number
                    let dayMatch = durationString.match(/(\d+)\s*days?/i);
                    let duration = dayMatch ? parseInt(dayMatch[1]) : 0;

                    function updateCheckout() {
                        let bookingDate = new Date(bookingInput.value);
                        if (!isNaN(bookingDate.getTime()) && duration > 0) {
                            bookingDate.setDate(bookingDate.getDate() + duration);
                            checkoutInput.value = bookingDate.toISOString().split('T')[0];
                        }
                    }

                    bookingInput.addEventListener('change', updateCheckout);
                });
                </script>

            <!-- <div class="flex items-center gap-2">
                <input type="checkbox" name="email_updates" id="email_updates"
                       class="rounded border-gray-300 text-teal-600 focus:ring-teal-600">
                <label for="email_updates" class="text-sm text-gray-700">Receive email updates about your booking.</label>
            </div> -->

            <!-- Payment Options -->
            <h3 class="font-semibold text-lg text-gray-800">Payment Options</h3>
            <div class="space-y-2">
                <label class="flex items-start gap-2">
                    <input type="radio" name="payment_option" value="advance" required
                        class="mt-1 text-teal-600 focus:ring-teal-600">
                    {{-- <span id="advance-label" class="text-sm text-gray-700">
                        Advance Payment (NRP <span id="prepayment-amount-display">0.00</span>) —
                        Pay NRP <span id="prepayment-amount-display-2">0.00</span> now,
                        remaining NRP <span id="remaining-amount-display">0.00</span> at destination
                    </span> --}}
                    <span id="advance-label" class="text-sm text-gray-700">
                        Advance Payment (<span id="advance-percentage">0</span>% of total) —
                        Pay NRP <span id="prepayment-amount-display">0.00</span> now,
                        remaining NRP <span id="remaining-amount-display">0.00</span> at destination
                    </span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="radio" name="payment_option" value="full"
                        class="mt-1 text-teal-600 focus:ring-teal-600">
                    <span class="text-sm text-gray-700">
                        Full Payment (NRP <span id="final-amount-display">{{ number_format($package->price, 2) }}</span>) —
                        Pay complete amount now and save processing fees
                    </span>
                </label>
            </div>

            <!-- Terms -->
            <div class="flex items-center gap-2 mt-4">
                <input type="checkbox" name="terms" id="terms" required
                       class="rounded border-gray-300 text-teal-600 focus:ring-teal-600">
                <label for="terms" class="text-sm text-gray-700">I agree to the Terms and Policy.</label>
            </div>

            <!-- Submit -->
            <button type="submit"
                    class="w-full bg-teal-600 text-white px-6 py-3 rounded-lg font-semibold shadow hover:bg-teal-700 transition">
                Complete Booking
            </button>
        </form>
    </div>

    <!-- Package Summary -->
    <div class="bg-gray-50 p-6 rounded-lg shadow">
        <h3 class="font-bold text-lg mb-4 text-teal-700">Package Summary</h3>
        <img src="{{ asset('storage/'.$package->image) }}" alt="{{ $package->name }}"
             class="w-full h-40 object-cover rounded mb-4">

        <ul class="space-y-2 text-sm text-gray-700">
            <li><strong>Trip:</strong> {{ $package->name }}</li>
            <li><strong>Duration:</strong> {{ $package->duration }}</li>
            <li><strong>Travelers:</strong> <span id="traveler-count">1</span></li>
            {{-- <li><strong>Type:</strong> {{ $package->type ?? 'Not specified' }}</li> --}}
            <li><strong>Price (per person):</strong> NRP {{ number_format($package->price, 2) }}</li>
            {{-- <li><strong>Pre-payment Amount:</strong> Nrs {{ number_format($package->prepayment_amount, 2) }}</li> --}}
            <li><strong>Pre-payment Amount:</strong> NRP <span id="prepayment-amount">{{ number_format($package->prepayment_amount, 2) }}</span></li>
            {{-- <li><strong>Total Amount:</strong> Nrs <span id="total-amount">{{ number_format($package->price, 2) }}</span></li>
            <li><strong>Final Amount:</strong> Nrs <span id="final-amount">{{ number_format($package->price, 2) }}</span></li> --}}
            <li><strong>Total Amount:</strong> NRP <span id="total-amount">{{ number_format($package->price, 2) }}</span></li>
            <li><strong>Discount:</strong> NRP <span id="discount-amount">0.00</span></li>
            <li><strong>Final Amount:</strong> NRP <span id="final-amount">{{ number_format($package->price, 2) }}</span></li>
            <li><strong>Amount Charged:</strong> NRP <span id="amount-charged">0.00</span></li>
            <li><strong>Remaining Amount:</strong> NRP <span id="remaining-amount">0.00</span></li>
        </ul>
{{--
<script>
document.addEventListener('DOMContentLoaded', function () {
    const adultsInput = document.querySelector('input[name="adults"]');
    const childrenInput = document.querySelector('input[name="children"]');
    const promoInput = document.getElementById('promo_code');
    const feedback = document.getElementById('promo-feedback');

    const travelerCount = document.getElementById('traveler-count');
    const totalAmount = document.getElementById('total-amount');
    const discountAmount = document.getElementById('discount-amount');
    const finalAmount = document.getElementById('final-amount');
    const prepaymentAmount = document.getElementById('prepayment-amount');

    // Dynamic spans inside radio labels
    const finalAmountDisplay = document.getElementById('final-amount-display');
    const prepaymentAmountDisplay = document.getElementById('prepayment-amount-display');
    const prepaymentAmountDisplay2 = document.getElementById('prepayment-amount-display-2');
    const remainingAmountDisplay = document.getElementById('remaining-amount-display');
    const advanceLabel = document.getElementById('advance-label');

    // Blade variables
    const pricePerPerson = @json($package->price);
    const basePrepayment = @json($package->prepayment_amount);
    const packageId = @json($package->id);

    async function updateSummary() {
        let adults = parseInt(adultsInput.value) || 0;
        let children = parseInt(childrenInput.value) || 0;
        let travelers = adults + children;

        travelerCount.textContent = travelers;

        let total = travelers * pricePerPerson;
        let discount = 0;

        // Validate promo via AJAX
        if (promoInput.value.trim()) {
            try {
                let response = await fetch("{{ route('promo.validate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ promo_code: promoInput.value.trim(), package_id: packageId })
                });

                let data = await response.json();

                if (data.valid) {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-green-600";

                    if (data.discount_type === "percent") {
                        discount = total * (data.discount_value / 100);
                    } else {
                        discount = data.discount_value;
                    }
                } else {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-red-600";
                }
            } catch (error) {
                console.error("Promo validation failed", error);
                feedback.textContent = "Error validating promo code.";
                feedback.className = "text-sm mt-1 text-red-600";
            }
        } else {
            feedback.textContent = "";
            feedback.className = "text-sm mt-1";
        }

        let final = Math.max(0, total - discount);

        // Update summary section
        totalAmount.textContent = total.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        discountAmount.textContent = discount.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        finalAmount.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Adjust prepayment dynamically
        let adjustedPrepayment;
        if (basePrepayment) {
            // If DB has a value, use it per traveler
            adjustedPrepayment = basePrepayment * travelers;
        } else {
            // Fallback: 20% of final total
            adjustedPrepayment = final * 0.2;
        }

        // Calculate percentage
        let percentage = ((adjustedPrepayment / final) * 100).toFixed(0);

        prepaymentAmount.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Update radio labels dynamically
        finalAmountDisplay.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        prepaymentAmountDisplay.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        prepaymentAmountDisplay2.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        let remaining = final - adjustedPrepayment;
        remainingAmountDisplay.textContent = remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Update advance label with percentage
        advanceLabel.textContent =
            `Advance Payment (${percentage}% of total) — Pay NRP ${adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 })} now, remaining NRP ${remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 })} at destination`;
    }

    //  Listen for changes
    adultsInput.addEventListener('input', updateSummary);
    childrenInput.addEventListener('input', updateSummary);
    promoInput.addEventListener('change', updateSummary);

    // Initial run
    updateSummary();
});
</script> --}}

{{-- <script>
document.addEventListener('DOMContentLoaded', function () {
    const adultsInput = document.querySelector('input[name="adults"]');
    const childrenInput = document.querySelector('input[name="children"]');
    const promoInput = document.getElementById('promo_code');
    const feedback = document.getElementById('promo-feedback');

    const travelerCount = document.getElementById('traveler-count');
    const totalAmount = document.getElementById('total-amount');
    const discountAmount = document.getElementById('discount-amount');
    const finalAmount = document.getElementById('final-amount');
    const prepaymentAmount = document.getElementById('prepayment-amount');

    // Dynamic spans inside radio labels
    const finalAmountDisplay = document.getElementById('final-amount-display');
    const prepaymentAmountDisplay = document.getElementById('prepayment-amount-display');
    const prepaymentAmountDisplay2 = document.getElementById('prepayment-amount-display-2');
    const remainingAmountDisplay = document.getElementById('remaining-amount-display');
    const advanceLabel = document.getElementById('advance-label');

    // New summary spans
    const amountChargedSpan = document.getElementById('amount-charged');
    const remainingSpan = document.getElementById('remaining-amount');

    // Payment radios
    const paymentRadios = document.querySelectorAll('input[name="payment_option"]');

    // Blade variables
    const pricePerPerson = @json($package->price);
    const basePrepayment = @json($package->prepayment_amount);
    const packageId = @json($package->id);

    async function updateSummary() {
        let adults = parseInt(adultsInput.value) || 0;
        let children = parseInt(childrenInput.value) || 0;
        let travelers = adults + children;

        travelerCount.textContent = travelers;

        let total = travelers * pricePerPerson;
        let discount = 0;

        // Promo validation
        if (promoInput.value.trim()) {
            try {
                let response = await fetch("{{ route('promo.validate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ promo_code: promoInput.value.trim(), package_id: packageId })
                });

                let data = await response.json();

                if (data.valid) {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-green-600";

                    if (data.discount_type === "percent") {
                        discount = total * (data.discount_value / 100);
                    } else {
                        discount = data.discount_value;
                    }
                } else {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-red-600";
                }
            } catch (error) {
                console.error("Promo validation failed", error);
                feedback.textContent = "Error validating promo code.";
                feedback.className = "text-sm mt-1 text-red-600";
            }
        } else {
            feedback.textContent = "";
            feedback.className = "text-sm mt-1";
        }

        let final = Math.max(0, total - discount);

        // Update summary section
        totalAmount.textContent = total.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        discountAmount.textContent = discount.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        finalAmount.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Adjust prepayment dynamically
        let adjustedPrepayment;
        if (basePrepayment) {
            adjustedPrepayment = basePrepayment * travelers;
        } else {
            adjustedPrepayment = final * 0.2;
        }

        prepaymentAmount.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Update radio labels dynamically
        finalAmountDisplay.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        prepaymentAmountDisplay.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        prepaymentAmountDisplay2.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        let remaining = final - adjustedPrepayment;

        // Decide based on selected payment option
        let selectedOption = document.querySelector('input[name="payment_option"]:checked');
        if (selectedOption && selectedOption.value === "full") {
            amountChargedSpan.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingSpan.textContent = (0).toLocaleString('en-NP', { minimumFractionDigits: 2 });
        } else {
            amountChargedSpan.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingSpan.textContent = remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        }

        // Update advance label with percentage
        let percentage = ((adjustedPrepayment / final) * 100).toFixed(0);
        advanceLabel.textContent =
            `Advance Payment (${percentage}% of total) — Pay NRP ${adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 })} now, remaining NRP ${remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 })} at destination`;
    }

    // Listen for changes
    adultsInput.addEventListener('input', updateSummary);
    childrenInput.addEventListener('input', updateSummary);
    promoInput.addEventListener('change', updateSummary);
    paymentRadios.forEach(radio => radio.addEventListener('change', updateSummary));

    // Initial run
    updateSummary();
});
</script> --}}
{{--
<script>
document.addEventListener('DOMContentLoaded', function () {
    const adultsInput = document.querySelector('input[name="adults"]');
    const childrenInput = document.querySelector('input[name="children"]');
    const promoInput = document.getElementById('promo_code');
    const feedback = document.getElementById('promo-feedback');

    const travelerCount = document.getElementById('traveler-count');
    const totalAmount = document.getElementById('total-amount');
    const discountAmount = document.getElementById('discount-amount');
    const finalAmount = document.getElementById('final-amount');
    const prepaymentAmount = document.getElementById('prepayment-amount');

    // Dynamic spans inside radio labels
    const finalAmountDisplay = document.getElementById('final-amount-display');
    const prepaymentAmountDisplay = document.getElementById('prepayment-amount-display');
    const prepaymentAmountDisplay2 = document.getElementById('prepayment-amount-display-2');
    const remainingAmountDisplay = document.getElementById('remaining-amount-display');
    const advanceLabel = document.getElementById('advance-label');

    // Summary spans
    const amountChargedSpan = document.getElementById('amount-charged');
    const remainingSpan = document.getElementById('remaining-amount');

    const paymentRadios = document.querySelectorAll('input[name="payment_option"]');

    const pricePerPerson = @json($package->price);
    const basePrepayment = @json($package->prepayment_amount);
    const packageId = @json($package->id);

    async function updateSummary() {
        let adults = parseInt(adultsInput.value) || 0;
        let children = parseInt(childrenInput.value) || 0;
        let travelers = adults + children;

        travelerCount.textContent = travelers;

        let total = travelers * pricePerPerson;
        let discount = 0;

        // Promo validation
        if (promoInput.value.trim()) {
            try {
                let response = await fetch("{{ route('promo.validate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ promo_code: promoInput.value.trim(), package_id: packageId })
                });

                let data = await response.json();

                if (data.valid) {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-green-600";

                    if (data.discount_type === "percent") {
                        discount = total * (data.discount_value / 100);
                    } else {
                        discount = data.discount_value;
                    }
                } else {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-red-600";
                }
            } catch (error) {
                console.error("Promo validation failed", error);
                feedback.textContent = "Error validating promo code.";
                feedback.className = "text-sm mt-1 text-red-600";
            }
        } else {
            feedback.textContent = "";
            feedback.className = "text-sm mt-1";
        }

        let final = Math.max(0, total - discount);

        // Update summary section
        totalAmount.textContent = total.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        discountAmount.textContent = discount.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        finalAmount.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Adjust prepayment dynamically
        let adjustedPrepayment;
        if (basePrepayment) {
            adjustedPrepayment = basePrepayment * travelers;
        } else {
            adjustedPrepayment = final * 0.2;
        }

        prepaymentAmount.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Update radio labels dynamically
        finalAmountDisplay.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        prepaymentAmountDisplay.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        prepaymentAmountDisplay2.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        let remaining = final - adjustedPrepayment;

        // Decide based on selected payment option
        let selectedOption = document.querySelector('input[name="payment_option"]:checked');
        if (selectedOption && selectedOption.value === "full") {
            amountChargedSpan.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingSpan.textContent = (0).toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingAmountDisplay.textContent = (0).toLocaleString('en-NP', { minimumFractionDigits: 2 });
        } else {
            amountChargedSpan.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingSpan.textContent = remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingAmountDisplay.textContent = remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        }

        // Update percentage text separately
        let percentage;
        if (basePrepayment) {
            percentage = ((basePrepayment / pricePerPerson) * 100).toFixed(0);
        } else {
            percentage = 20;
        }
        // Replace only the first text node of advanceLabel
        advanceLabel.childNodes[0].textContent = `Advance Payment (${percentage}% of total) — `;
    }

    adultsInput.addEventListener('input', updateSummary);
    childrenInput.addEventListener('input', updateSummary);
    promoInput.addEventListener('change', updateSummary);
    paymentRadios.forEach(radio => radio.addEventListener('change', updateSummary));

    updateSummary();
});
</script> --}}
{{--
<script>
document.addEventListener('DOMContentLoaded', function () {
    const adultsInput = document.querySelector('input[name="adults"]');
    const childrenInput = document.querySelector('input[name="children"]');
    const promoInput = document.getElementById('promo_code');
    const feedback = document.getElementById('promo-feedback');

    const travelerCount = document.getElementById('traveler-count');
    const totalAmount = document.getElementById('total-amount');
    const discountAmount = document.getElementById('discount-amount');
    const finalAmount = document.getElementById('final-amount');
    const prepaymentAmount = document.getElementById('prepayment-amount');

    // Dynamic spans inside radio labels
    const finalAmountDisplay = document.getElementById('final-amount-display');
    const prepaymentAmountDisplay = document.getElementById('prepayment-amount-display');
    const prepaymentAmountDisplay2 = document.getElementById('prepayment-amount-display-2');
    const remainingAmountDisplay = document.getElementById('remaining-amount-display');

    // Summary spans
    const amountChargedSpan = document.getElementById('amount-charged');
    const remainingSpan = document.getElementById('remaining-amount');

    const paymentRadios = document.querySelectorAll('input[name="payment_option"]');

    const pricePerPerson = @json($package->price);
    const basePrepayment = @json($package->prepayment_amount);
    const packageId = @json($package->id);

    async function updateSummary() {
        let adults = parseInt(adultsInput.value) || 0;
        let children = parseInt(childrenInput.value) || 0;
        let travelers = adults + children;

        travelerCount.textContent = travelers;

        let total = travelers * pricePerPerson;
        let discount = 0;

        // Promo validation
        if (promoInput.value.trim()) {
            try {
                let response = await fetch("{{ route('promo.validate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ promo_code: promoInput.value.trim(), package_id: packageId })
                });

                let data = await response.json();

                if (data.valid) {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-green-600";

                    if (data.discount_type === "percent") {
                        discount = total * (data.discount_value / 100);
                    } else {
                        discount = data.discount_value;
                    }
                } else {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-red-600";
                }
            } catch (error) {
                console.error("Promo validation failed", error);
                feedback.textContent = "Error validating promo code.";
                feedback.className = "text-sm mt-1 text-red-600";
            }
        } else {
            feedback.textContent = "";
            feedback.className = "text-sm mt-1";
        }

        let final = Math.max(0, total - discount);

        // Update summary section
        totalAmount.textContent = total.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        discountAmount.textContent = discount.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        finalAmount.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Adjust prepayment dynamically
        let adjustedPrepayment;
        if (basePrepayment) {
            adjustedPrepayment = basePrepayment * travelers;
        } else {
            adjustedPrepayment = final * 0.2;
        }

        prepaymentAmount.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Update radio labels dynamically
        finalAmountDisplay.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        prepaymentAmountDisplay.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        prepaymentAmountDisplay2.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        let remaining = final - adjustedPrepayment;

        // Decide based on selected payment option
        let selectedOption = document.querySelector('input[name="payment_option"]:checked');
        if (selectedOption && selectedOption.value === "full") {
            amountChargedSpan.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingSpan.textContent = (0).toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingAmountDisplay.textContent = (0).toLocaleString('en-NP', { minimumFractionDigits: 2 });
        } else {
            amountChargedSpan.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingSpan.textContent = remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingAmountDisplay.textContent = remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        }

        // ✅ Update percentage based on adjusted prepayment vs final
        let percentage = final > 0 ? ((adjustedPrepayment / final) * 100).toFixed(0) : 0;
        document.getElementById('advance-percentage').textContent = percentage;
    }

    adultsInput.addEventListener('input', updateSummary);
    childrenInput.addEventListener('input', updateSummary);
    promoInput.addEventListener('change', updateSummary);
    paymentRadios.forEach(radio => radio.addEventListener('change', updateSummary));

    updateSummary();
});
</script> --}}

<script>
document.addEventListener('DOMContentLoaded', function () {
    const adultsInput = document.querySelector('input[name="adults"]');
    const childrenInput = document.querySelector('input[name="children"]');
    const promoInput = document.getElementById('promo_code');
    const feedback = document.getElementById('promo-feedback');

    const travelerCount = document.getElementById('traveler-count');
    const totalAmount = document.getElementById('total-amount');
    const discountAmount = document.getElementById('discount-amount');
    const finalAmount = document.getElementById('final-amount');
    const prepaymentAmount = document.getElementById('prepayment-amount');

    // Dynamic spans inside radio labels
    const finalAmountDisplay = document.getElementById('final-amount-display');
    const prepaymentAmountDisplay = document.getElementById('prepayment-amount-display');
    const remainingAmountDisplay = document.getElementById('remaining-amount-display');

    // Summary spans
    const amountChargedSpan = document.getElementById('amount-charged');
    const remainingSpan = document.getElementById('remaining-amount');

    const paymentRadios = document.querySelectorAll('input[name="payment_option"]');

    const pricePerPerson = @json($package->price);
    const basePrepayment = @json($package->prepayment_amount);
    const packageId = @json($package->id);

    async function updateSummary() {
        let adults = parseInt(adultsInput.value) || 0;
        let children = parseInt(childrenInput.value) || 0;
        let travelers = adults + children;

        travelerCount.textContent = travelers;

        let total = travelers * pricePerPerson;
        let discount = 0;

        // Promo validation
        if (promoInput.value.trim()) {
            try {
                let response = await fetch("{{ route('promo.validate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ promo_code: promoInput.value.trim(), package_id: packageId })
                });

                let data = await response.json();

                if (data.valid) {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-green-600";

                    if (data.discount_type === "percent") {
                        discount = total * (data.discount_value / 100);
                    } else {
                        discount = data.discount_value;
                    }
                } else {
                    feedback.textContent = data.message;
                    feedback.className = "text-sm mt-1 text-red-600";
                }
            } catch (error) {
                console.error("Promo validation failed", error);
                feedback.textContent = "Error validating promo code.";
                feedback.className = "text-sm mt-1 text-red-600";
            }
        } else {
            feedback.textContent = "";
            feedback.className = "text-sm mt-1";
        }

        let final = Math.max(0, total - discount);

        // Update summary section
        totalAmount.textContent = total.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        discountAmount.textContent = discount.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        finalAmount.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Adjust prepayment dynamically
        let adjustedPrepayment;
        if (basePrepayment) {
            adjustedPrepayment = basePrepayment * travelers;
        } else {
            adjustedPrepayment = final * 0.2;
        }

        prepaymentAmount.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        // Update radio labels dynamically
        finalAmountDisplay.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        prepaymentAmountDisplay.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });

        let remaining = final - adjustedPrepayment;

        // Decide based on selected payment option
        let selectedOption = document.querySelector('input[name="payment_option"]:checked');
        if (selectedOption && selectedOption.value === "full") {
            amountChargedSpan.textContent = final.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingSpan.textContent = (0).toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingAmountDisplay.textContent = (0).toLocaleString('en-NP', { minimumFractionDigits: 2 });
        } else {
            amountChargedSpan.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingSpan.textContent = remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 });
            remainingAmountDisplay.textContent = remaining.toLocaleString('en-NP', { minimumFractionDigits: 2 });

            // Only update Advance label when Advance is selected
            let percentage = final > 0 ? ((adjustedPrepayment / final) * 100).toFixed(0) : 0;
            document.getElementById('advance-percentage').textContent = percentage;
            prepaymentAmountDisplay.textContent = adjustedPrepayment.toLocaleString('en-NP', { minimumFractionDigits: 2 });
        }
    }

    adultsInput.addEventListener('input', updateSummary);
    childrenInput.addEventListener('input', updateSummary);
    promoInput.addEventListener('change', updateSummary);
    paymentRadios.forEach(radio => radio.addEventListener('change', updateSummary));

    updateSummary();
});
</script>
    </div>

</div>

</body>
</html>
