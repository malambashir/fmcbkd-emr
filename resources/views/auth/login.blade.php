
<x-guest-layout>
<div class="w-full">

    <!-- Login Heading -->
    <div class="text-center mb-8">

        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-green-100 text-green-800 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 016.5 3H20v16H6.5A2.5 2.5 0 014 16.5v-11z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16.5A2.5 2.5 0 016.5 14H20"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v5m-2.5-2.5h5"/>
            </svg>
        </div>

        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
            FMC BKD EMR
        </h1>

        <p class="text-sm font-medium text-gray-500 mt-2">
            Electronic Medical Records Management System
        </p>

        <h2 class="text-xl font-bold text-slate-800 mt-8">
            User Authentication
        </h2>

        <p class="text-sm text-gray-500 mt-2">
            Sign in using your authorised staff account
        </p>

    </div>

    <!-- Session Status -->
    <x-auth-session-status
        class="mb-4"
        :status="session('status')"
    />

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div>

            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                Email Address
            </label>

            <div class="relative">

                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 8v5a2 2 0 004 0v-1a8 8 0 10-3 6.25"/>
                    </svg>
                </span>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Enter your official email address"
                    class="block w-full rounded-xl border border-gray-300 bg-white py-4 pl-12 pr-4 text-gray-800 placeholder-gray-400 focus:border-green-700 focus:ring-2 focus:ring-green-100"
                >

            </div>

            <x-input-error :messages="$errors->get('email')" class="mt-2"/>

        </div>

        <!-- Password -->
        <div class="mt-6">

            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                Password
            </label>

            <div class="relative">

                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <rect x="5" y="10" width="14" height="11" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 118 0v3"/>
                    </svg>
                </span>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    class="block w-full rounded-xl border border-gray-300 bg-white py-4 pl-12 pr-16 text-gray-800 placeholder-gray-400 focus:border-green-700 focus:ring-2 focus:ring-green-100"
                >

                <button
                    type="button"
                    id="togglePassword"
                    aria-label="Show password"
                    aria-pressed="false"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-sm font-semibold text-green-800 hover:text-green-950"
                >
                    Show
                </button>

            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2"/>

        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-5">

            <label for="remember_me" class="flex items-center gap-2 text-sm text-gray-600">

                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-gray-300 text-green-700 focus:ring-green-600"
                >

                Remember me

            </label>

        </div>

        <!-- Login Button -->
        <div class="mt-7">

            <button
                type="submit"
                class="w-full flex items-center justify-center gap-3 rounded-xl bg-green-800 hover:bg-green-900 text-white font-bold py-4 px-6 shadow-lg shadow-green-900/10 transition duration-200 focus:outline-none focus:ring-4 focus:ring-green-200"
            >

                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m0 0l4-4m-4 4l4 4"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 5V3h7v18h-7v-2"/>
                </svg>

                LOG IN

            </button>

        </div>

        <!-- Forgot Password -->
        @if (Route::has('password.request'))
            <div class="text-center mt-6">

                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-semibold text-blue-700 hover:text-blue-900 hover:underline"
                >
                    Forgot Password?
                </a>

            </div>
        @endif

    </form>

    <!-- Security Notice -->
    <div class="mt-8 border-t border-gray-200 pt-6">

        <div class="flex items-center justify-center gap-2 text-sm text-gray-600">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
            </svg>

            <span class="font-semibold text-gray-800">Secure Access</span>

            <span class="text-gray-300">|</span>

            <span>Authorised Users Only</span>

        </div>

        <p class="text-xs text-center text-gray-400 mt-3 leading-relaxed">
            This system is restricted to authorised Federal Medical Centre Birnin Kudu personnel.
            Keep your login credentials confidential.
        </p>

    </div>

</div>

<!-- Password Visibility -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const password = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');

        if (password && toggle) {

            toggle.addEventListener('click', function () {

                const isHidden = password.type === 'password';

                password.type = isHidden ? 'text' : 'password';

                toggle.textContent = isHidden ? 'Hide' : 'Show';

                toggle.setAttribute(
                    'aria-label',
                    isHidden ? 'Hide password' : 'Show password'
                );

                toggle.setAttribute('aria-pressed', isHidden ? 'true' : 'false');

            });

        }

    });
</script>
</x-guest-layout>
