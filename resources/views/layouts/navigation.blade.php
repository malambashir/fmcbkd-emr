
<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">

    <!-- Main Navigation -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center min-h-20">

            <!-- Hospital Branding -->
            <div class="flex items-center min-w-0">

                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3">

                    <img
                        src="{{ asset('images/fmc-bkd-logo.png') }}"
                        alt="FMC Birnin Kudu Logo"
                        class="h-14 w-16 object-contain shrink-0"
                    >

                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-blue-950">
                            FEDERAL MEDICAL CENTRE BIRNIN KUDU
                        </span>

                        <span class="text-xs font-bold text-blue-900">
                            BIRNIN KUDU, JIGAWA STATE
                        </span>

                        <span class="text-xs text-gray-500">
                            Electronic Medical Records Management System
                        </span>

                        <span class="text-xs italic text-gray-500">
                            Until Our Clients Are Satisfied
                        </span>
                    </div>

                </a>

            </div>


            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-1">

                <!-- Dashboard -->
                <x-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard')"
                >
                    Dashboard
                </x-nav-link>

                <!-- Patient Management -->
               
                <x-nav-link
                    :href="route('patients.index')"
                    :active="request()->routeIs('patients.*')"
                >
                    Patients
                </x-nav-link>

                <!-- Clinical Management -->
                <x-nav-link
                    :href="route('clinical.encounters.index')"
                    :active="request()->routeIs('clinical.encounters.*') || request()->routeIs('clinical.vitals.*')"
                >
                    Clinical
                </x-nav-link>

                <!-- Appointments -->
                <x-nav-link
                    :href="route('appointments.index')"
                    :active="request()->routeIs('appointments.*')"
                >
                    Appointments
                </x-nav-link>

                <!-- Laboratory -->
                <span class="px-3 py-2 text-sm text-gray-400 cursor-not-allowed"
                      title="Coming soon">
                    Laboratory
                </span>

                <!-- Pharmacy -->
                <span class="px-3 py-2 text-sm text-gray-400 cursor-not-allowed"
                      title="Coming soon">
                    Pharmacy
                </span>

                <!-- Radiology -->
                <span class="px-3 py-2 text-sm text-gray-400 cursor-not-allowed"
                      title="Coming soon">
                    Radiology
                </span>

            </div>


            <!-- User Account Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-4">

                <x-dropdown align="right" width="56">

                    <x-slot name="trigger">

                        <button class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 hover:text-blue-900 rounded-lg hover:bg-gray-50 transition">

                            <span>{{ Auth::user()->name }}</span>

                            <svg class="h-4 w-4 fill-current"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 20 20">

                                <path fill-rule="evenodd"
                                      d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                      clip-rule="evenodd"/>

                            </svg>

                        </button>

                    </x-slot>


                    <x-slot name="content">

                        <div class="px-4 py-3 border-b border-gray-100">

                            <p class="text-sm font-semibold text-gray-800">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-xs text-gray-500 mt-1">
                                {{ Auth::user()->email }}
                            </p>

                        </div>


                        <!-- Profile -->
                        <x-dropdown-link :href="route('profile.edit')">
                            My Profile
                        </x-dropdown-link>


                        <!-- Staff Administration -->
                        @if(Auth::user()->hasPermission('users.view'))

                            <x-dropdown-link :href="route('admin.staff.index')">
                                Staff Accounts
                            </x-dropdown-link>

                        @endif


                        <!-- Logout -->
                        <div class="border-t border-gray-100">

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link
                                    :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                >
                                    Log Out
                                </x-dropdown-link>

                            </form>

                        </div>

                    </x-slot>

                </x-dropdown>

            </div>


            <!-- Mobile Menu Button -->
            <div class="flex items-center lg:hidden">

                <button
                    @click="open = !open"
                    class="p-2 rounded-md text-gray-500 hover:bg-gray-100"
                    aria-label="Toggle navigation menu"
                >

                    <svg class="h-6 w-6"
                         stroke="currentColor"
                         fill="none"
                         viewBox="0 0 24 24">

                        <path
                            :class="{'hidden': open, 'inline-flex': !open}"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <path
                            :class="{'hidden': !open, 'inline-flex': open}"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />

                    </svg>

                </button>

            </div>

        </div>

    </div>


    <!-- Mobile Navigation -->
    <div
        x-show="open"
        x-transition
        class="lg:hidden border-t border-gray-200 bg-white"
    >

        <div class="px-4 py-3 space-y-1">

            <x-responsive-nav-link
                :href="route('dashboard')"
                :active="request()->routeIs('dashboard')"
            >
                Dashboard
            </x-responsive-nav-link>

            <div class="px-3 pt-3 pb-1 text-xs font-bold uppercase tracking-wider text-gray-400">
                EMR Modules
            </div>

            <!-- Patient Management -->
            <x-responsive-nav-link
                :href="route('patients.index')"
                :active="request()->routeIs('patients.*')"
            >
                Patient Management
            </x-responsive-nav-link>

           <!-- Appointments -->
            <x-responsive-nav-link
                :href="route('appointments.index')"
                :active="request()->routeIs('appointments.*')"
            >
                Appointments
            </x-responsive-nav-link>

            <div class="px-3 py-2 text-sm text-gray-400">
                Laboratory — Coming soon
            </div>

            <div class="px-3 py-2 text-sm text-gray-400">
                Pharmacy — Coming soon
            </div>

            <div class="px-3 py-2 text-sm text-gray-400">
                Radiology — Coming soon
            </div>

        </div>


        <!-- Mobile Account Information -->
        <div class="border-t border-gray-200 px-4 py-4">

            <div class="mb-3">

                <p class="text-sm font-semibold text-gray-800">
                    {{ Auth::user()->name }}
                </p>

                <p class="text-xs text-gray-500">
                    {{ Auth::user()->email }}
                </p>

            </div>


            <div class="space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')">
                    My Profile
                </x-responsive-nav-link>


                @if(Auth::user()->hasPermission('users.view'))

                    <x-responsive-nav-link :href="route('admin.staff.index')">
                        Staff Accounts
                    </x-responsive-nav-link>

                @endif


                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        Log Out
                    </x-responsive-nav-link>

                </form>

            </div>

        </div>

    </div>

</nav>
