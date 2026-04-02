<x-guest-layout>

    <div class="max-w-md mx-auto mt-10 p-6 bg-white shadow-md rounded-md">

        <!-- Flash Message Popup -->
        @if(session('success') || session('error'))
            <div id="flash-message"
                class="mb-4 px-4 py-2 rounded shadow-md font-medium transition-opacity duration-500
                {{ session('success') ? 'bg-green-100 text-green-800 border border-green-300' : 'bg-red-100 text-red-800 border border-red-300' }}">
                {{ session('success') ?? session('error') }}
            </div>
        @endif

        <!-- Logo -->
        <div class="text-center mb-6">
            <a href="/" class="text-2xl font-bold block">
                <span class="text-black">Nepal</span>
                <span class="text-primary">Trails</span>
            </a>
            <p class="text-sm text-gray-500 mt-1">
                Explore the beauty of Nepal
            </p>
        </div>

        <h2 class="text-xl font-bold text-center mb-6">
            Register your account
        </h2>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <!-- Full Name -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Full Name
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:ring-primary focus:border-primary">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Email address
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:ring-primary focus:border-primary">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Your password
                </label>
                <input type="password" name="password" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:ring-primary focus:border-primary">
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">
                    Enter password again
                </label>
                <input type="password" name="password_confirmation" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:ring-primary focus:border-primary">
            </div>

            <!-- Role -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">
                    Register As
                </label>
                <select name="role" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:ring-primary focus:border-primary">
                    <option value="traveler" selected>Traveler</option>
                    <option value="travel agency">Travel Agency</option>
                </select>
                @error('role') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Register Button -->
            <button type="submit"
                class="w-full bg-primary text-white py-2 px-4 rounded-md
                       hover:bg-primary/90 transition">
                Register
            </button>
        </form>

        <!-- Login Link -->
        <div class="mt-4 text-center text-sm">
            I already have an account.
            <a href="{{ route('login') }}" class="text-primary hover:underline">
                Login
            </a>
        </div>
    </div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
    const flash = document.getElementById('flash-message');

    function fadeOut(el) {
        el.style.transition = "opacity 0.5s ease";
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    }

    if(flash) setTimeout(() => fadeOut(flash), 5000);

    window.dismissFlash = () => { if(flash) fadeOut(flash); }

    // Inline validation
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input, select');

    function showError(input, message) {
        let error = input.nextElementSibling;
        if(!error || !error.classList.contains('text-red-500')) {
            error = document.createElement('span');
            error.classList.add('text-red-500', 'text-sm');
            input.parentNode.appendChild(error);
        }
        error.textContent = message;
        input.classList.add('border-red-500');
    }

    function clearError(input) {
        let error = input.nextElementSibling;
        if(error && error.classList.contains('text-red-500')) error.remove();
        input.classList.remove('border-red-500');
    }

    // Remove error on typing/selecting
    inputs.forEach(input => {
        input.addEventListener('input', () => { clearError(input); if(flash) fadeOut(flash); });
        input.addEventListener('change', () => { if(flash) fadeOut(flash); });
    });

    // Validate on submit
    form.addEventListener('submit', function(e) {
        let valid = true;
        const password = form.querySelector('#password').value;

        inputs.forEach(input => {
            if(input.value.trim() === '') {
                showError(input, 'This field is required');
                valid = false;
            } else {
                clearError(input);
            }

            if(input.type === 'email' && input.value.trim() !== '') {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if(!re.test(input.value.trim())) {
                    showError(input, 'Enter a valid email');
                    valid = false;
                }
            }

            if(input.name === 'password_confirmation' && input.value !== password) {
                showError(input, 'Passwords do not match');
                valid = false;
            }
        });

        if(!valid) e.preventDefault();
    });
});
</script>

</x-guest-layout>
