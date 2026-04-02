<x-guest-layout>

    <!-- LOGIN FORM -->
    <div class="max-w-md mx-auto mt-24 p-6 bg-white shadow-md rounded-md">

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
            Login to your account
        </h2>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Email address
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:ring-primary focus:border-primary">
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Your password
                </label>
                <input type="password" name="password" required
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                           focus:ring-primary focus:border-primary">
            </div>

            <!-- Forgot Password -->
            <div class="mb-4 text-right">
                <a href="{{ route('password.request') }}"
                class="text-sm text-primary hover:underline">
                    Forgot password?
                </a>
            </div>

            <!-- Remember Me -->
            <div class="mb-4 flex items-center">
                <input type="checkbox" name="remember"
                    class="rounded border-gray-300 text-primary shadow-sm
                           focus:ring-primary accent-primary">
                <label class="ml-2 text-sm text-gray-600">
                    Remember me
                </label>
            </div>

            <!-- Login Button -->
            <button type="submit"
                class="w-full bg-primary text-white py-2 px-4 rounded-md
                       hover:bg-primary/90 transition">
                Login
            </button>
        </form>

        <!-- Register Link -->
        <div class="mt-4 text-center text-sm">
            Don’t have an account?
            <a href="{{ route('register') }}" class="text-primary hover:underline">
                Register
            </a>
        </div>
    </div>

    <!-- JS for flash messages and inline validation -->
    <script>
    document.addEventListener("DOMContentLoaded", function() {

        const flash = document.getElementById('flash-message');
        if (flash) setTimeout(() => fadeOut(flash), 5000);

        function fadeOut(el) {
            el.style.transition = "opacity 0.5s ease";
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }

        const form = document.querySelector('form');
        const inputs = form.querySelectorAll('input');

        function showError(input, message) {
            let error = input.nextElementSibling;
            if (!error || !error.classList.contains('text-red-500')) {
                error = document.createElement('span');
                error.classList.add('text-red-500', 'text-sm');
                input.parentNode.appendChild(error);
            }
            error.textContent = message;
            input.classList.add('border-red-500');
        }

        function clearError(input) {
            let error = input.nextElementSibling;
            if (error && error.classList.contains('text-red-500')) error.remove();
            input.classList.remove('border-red-500');
        }

        inputs.forEach(input => {
            input.addEventListener('input', () => {
                clearError(input);
                if (flash) fadeOut(flash);
            });
        });

        form.addEventListener('submit', function(e) {
            let valid = true;

            inputs.forEach(input => {
                if (input.value.trim() === '') {
                    showError(input, 'This field is required');
                    valid = false;
                }

                if (input.type === 'email' && input.value.trim() !== '') {
                    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!re.test(input.value.trim())) {
                        showError(input, 'Enter a valid email');
                        valid = false;
                    }
                }
            });

            if (!valid) e.preventDefault();
        });
    });
    </script>

</x-guest-layout>
