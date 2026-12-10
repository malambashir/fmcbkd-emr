
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>FMC BKD | Electronic Medical Records System</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900">

    <main class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-green-50 flex items-center justify-center p-2 sm:p-3">

        <div class="w-full max-w-7xl bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">

            <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[620px]">

                <!-- Hospital Branding Panel -->
                <section class="relative bg-gradient-to-br from-green-900 via-green-800 to-blue-950 text-white flex flex-col items-center justify-center text-center p-5 sm:p-7 overflow-hidden">

                    <div class="absolute -top-24 -left-24 w-64 h-64 rounded-full border-[30px] border-white/10"></div>
                    <div class="absolute -bottom-28 -right-24 w-80 h-80 rounded-full border-[35px] border-white/10"></div>

                    <div class="relative z-10" style="position: relative; top: -30px;">

                        <div class="bg-white rounded-xl p-3 shadow-xl inline-block mb-5">

                            <img
                                src="{{ asset('images/fmc-bkd-logo.png') }}"
                                alt="FMC Birnin Kudu Logo"
                                class="w-24 h-24 object-contain"
                            >

                        </div>

                        <h1 class="text-xl sm:text-2xl font-extrabold tracking-wide">
                            FEDERAL MEDICAL CENTRE
                        </h1>

                        <h2 class="text-lg sm:text-xl font-bold text-green-200 mt-1">
                            BIRNIN KUDU
                        </h2>

                        <p class="text-sm text-green-100 mt-1">
                            JIGAWA STATE, NIGERIA
                        </p>

                        <div class="w-20 h-1 bg-green-300 mx-auto my-5 rounded-full"></div>

                        <h3 class="text-lg font-bold">
                            Electronic Medical Records
                        </h3>

                        <p class="text-base font-medium text-green-100">
                            Management System
                        </p>

                        <p class="italic text-sm text-green-200 mt-5">
                            "Until Our Clients Are Satisfied"
                        </p>

                    </div>

                    <div class="relative z-10 mt-7 text-xs text-green-100"
                            style="position: relative; top: -40px;">
                        Secure Digital Healthcare Information Management
                    </div>

                </section>

                <!-- Authentication Panel -->
                <section class="flex flex-col justify-center p-4 sm:p-5 lg:p-6">

                    <div class="w-full max-w-sm mx-auto">

                        {{ $slot }}

                    </div>

                    <div class="text-center mt-5">

                        <p class="text-xs text-gray-500">
                            Secure Access | Authorised Users Only
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            &copy; {{ date('Y') }} Federal Medical Centre Birnin Kudu.
                            All rights reserved.
                        </p>

                    </div>

                </section>

            </div>

        </div>

    </main>

</body>
</html>
