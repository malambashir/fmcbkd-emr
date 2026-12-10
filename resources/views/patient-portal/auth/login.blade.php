
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Portal Login | FMC Birnin Kudu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8">

        <div class="text-center mb-8">

            <h1 class="text-2xl font-bold text-blue-900">
                FMC Birnin Kudu
            </h1>

            <p class="text-gray-500 mt-2">
                Patient Online Portal
            </p>

            <h2 class="text-xl font-semibold mt-6">
                Patient Login
            </h2>

            <p class="text-sm text-gray-500 mt-2">
                Sign in to manage your hospital appointments.
            </p>

        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('patient-portal.login.store') }}">

            @csrf

            <div class="mb-5">

                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Enter your registered email"
                >

            </div>

            <div class="mb-6">

                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Enter your password"
                >

            </div>

            <button
                type="submit"
                class="w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg transition"
            >
                Sign In
            </button>

        </form>

        <div class="text-center mt-6 text-sm text-gray-500">

            <p>
                Need assistance accessing your account?
            </p>

            <p class="mt-2">
                Please contact FMC Birnin Kudu Medical Records.
            </p>

        </div>

        <div class="text-center mt-6">

            <a href="{{ route('patient-portal.login')}}"
               class="text-blue-700 hover:underline text-sm">
                Staff Login
            </a>

        </div>

    </div>

</body>
</html>
