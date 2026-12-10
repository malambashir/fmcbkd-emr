
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-bold text-xl text-blue-950 leading-tight">
                    EMR Dashboard
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Federal Medical Centre Birnin Kudu
                </p>
            </div>

            <div class="text-sm text-gray-500">
                {{ now()->format('l, d F Y') }}
            </div>
        </div>
    </x-slot>

    @php
        $user = auth()->user();

        $totalPatients = $user->hasPermission('patients.view')
            ? \App\Models\Patient::count() : 0;

        $activePatients = $user->hasPermission('patients.view')
            ? \App\Models\Patient::where('status', 'active')->count() : 0;

        $patientsToday = $user->hasPermission('patients.view')
            ? \App\Models\Patient::whereDate('created_at', today())->count() : 0;

        $canViewClinical = $user->hasPermission('clinical.view');
        $canCreateConsultation = $user->hasPermission('consultations.create');
        $canRecordVitals = $user->hasPermission('clinical.vitals.record');

        $canAccessClinical = $canViewClinical
            || $canCreateConsultation
            || $canRecordVitals;
    @endphp

    <div class="py-8 bg-gray-100 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- WELCOME SECTION --}}
            <div class="rounded-xl shadow-lg p-6 sm:p-8 text-white mb-8"
                 style="background: linear-gradient(110deg, #172554 0%, #1d4ed8 100%);">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                    <div>
                        <p class="text-blue-100 text-sm font-medium">
                            Welcome back,
                        </p>

                        <h1 class="text-2xl sm:text-3xl font-bold mt-1">
                            {{ $user->name }}
                        </h1>

                        <p class="text-blue-100 text-sm mt-3">
                            Welcome to the Electronic Medical Records Management System.
                        </p>

                        <p class="text-blue-100 text-xs mt-2">
                            Secure digital healthcare information management.
                        </p>
                    </div>

                    <div class="bg-white/10 rounded-lg p-4 min-w-48">

                        <p class="text-xs text-blue-100">ACCOUNT STATUS</p>

                        <div class="flex items-center gap-2 mt-2">
                            <span class="h-3 w-3 rounded-full bg-green-400"></span>
                            <span class="font-semibold">Active Session</span>
                        </div>

                        <p class="text-xs text-blue-100 mt-2 break-all">
                            {{ $user->email }}
                        </p>

                    </div>
                </div>
            </div>

            {{-- HOSPITAL OVERVIEW --}}
            <div class="mb-8">

                <div class="mb-4">
                    <h3 class="text-lg font-bold text-gray-800">
                        Hospital Overview
                    </h3>

                    <p class="text-sm text-gray-500">
                        Live patient statistics from the hospital database.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    @if($user->hasPermission('patients.view'))

                        <a href="{{ route('patients.index') }}"
                           class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md hover:border-blue-400 transition">

                            <p class="text-sm text-gray-500">Total Patients</p>

                            <h3 class="text-3xl font-bold text-blue-900 mt-2">
                                {{ number_format($totalPatients) }}
                            </h3>

                            <p class="text-xs text-blue-700 mt-4">
                                View patient directory →
                            </p>
                        </a>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                            <p class="text-sm text-gray-500">Active Patients</p>

                            <h3 class="text-3xl font-bold text-green-700 mt-2">
                                {{ number_format($activePatients) }}
                            </h3>

                            <p class="text-xs text-gray-400 mt-4">
                                Patients with active status
                            </p>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                            <p class="text-sm text-gray-500">Registered Today</p>

                            <h3 class="text-3xl font-bold text-purple-700 mt-2">
                                {{ number_format($patientsToday) }}
                            </h3>

                            <p class="text-xs text-gray-400 mt-4">
                                New patient registrations today
                            </p>
                        </div>

                    @endif

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                        <p class="text-sm text-gray-500">Appointments</p>

                        <h3 class="text-2xl font-bold text-gray-400 mt-2">—</h3>

                        <p class="text-xs text-gray-400 mt-4">
                            Appointment module pending
                        </p>
                    </div>

                </div>
            </div>

            {{-- PATIENT SERVICES --}}
            @if($user->hasPermission('patients.view') || $user->hasPermission('patients.create'))

                <div class="mb-8">

                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        Patient Services
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                        @if($user->hasPermission('patients.view'))
                            <a href="{{ route('patients.index') }}"
                               class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition">

                                <h4 class="font-bold text-gray-800 mb-3">
                                    👥 Patient Directory
                                </h4>

                                <p class="text-sm text-gray-500">
                                    View registered patients, search records and access patient profiles.
                                </p>

                                <span class="inline-block mt-4 text-xs font-semibold text-green-700 bg-green-100 px-3 py-1 rounded-full">
                                    Available
                                </span>
                            </a>
                        @endif

                        @if($user->hasPermission('patients.create'))
                            <a href="{{ route('patients.create') }}"
                               class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition">

                                <h4 class="font-bold text-gray-800 mb-3">
                                    ➕ Register New Patient
                                </h4>

                                <p class="text-sm text-gray-500">
                                    Register a new patient and capture demographic and next-of-kin information.
                                </p>

                                <span class="inline-block mt-4 text-xs font-semibold text-green-700 bg-green-100 px-3 py-1 rounded-full">
                                    Available
                                </span>
                            </a>
                        @endif

                        @if($user->hasPermission('patients.duplicate.approve'))
                            <a href="{{ route('patients.duplicate-reviews.index') }}"
                               class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md transition">

                                <h4 class="font-bold text-gray-800 mb-3">
                                    🔍 Duplicate Investigations
                                </h4>

                                <p class="text-sm text-gray-500">
                                    Review and investigate exceptional duplicate registration cases.
                                </p>

                                <span class="inline-block mt-4 text-xs font-semibold text-green-700 bg-green-100 px-3 py-1 rounded-full">
                                    Available
                                </span>
                            </a>
                        @endif

                    </div>
                </div>
            @endif

            {{-- CLINICAL MANAGEMENT --}}
            @if($canAccessClinical)

                <div class="mb-8">

                    <div class="mb-4">
                        <h3 class="text-lg font-bold text-gray-800">
                            Clinical Management
                        </h3>

                        <p class="text-sm text-gray-500">
                            Access consultations, patient observations and clinical records.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                        {{-- ENCOUNTER DIRECTORY --}}
                        @if($canViewClinical)
                            <a href="{{ route('clinical.encounters.index') }}"
                               class="block bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md hover:border-blue-400 transition">

                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-blue-100 text-blue-700 p-3 rounded-lg text-xl">
                                        🩺
                                    </div>

                                    <h4 class="font-bold text-gray-800">
                                        Clinical Encounters
                                    </h4>
                                </div>

                                <p class="text-sm text-gray-500">
                                    View consultations and access patient clinical encounter records.
                                </p>

                                <span class="inline-block mt-4 text-xs font-semibold text-green-700 bg-green-100 px-3 py-1 rounded-full">
                                    Available
                                </span>
                            </a>
                        @endif

                        {{-- NEW CONSULTATION --}}
                        @if($canCreateConsultation)
                            <a href="{{ route('clinical.encounters.create') }}"
                               class="block bg-white rounded-xl border border-gray-200 shadow-sm p-5 hover:shadow-md hover:border-green-400 transition">

                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-green-100 text-green-700 p-3 rounded-lg text-xl">
                                        ➕
                                    </div>

                                    <h4 class="font-bold text-gray-800">
                                        New Consultation
                                    </h4>
                                </div>

                                <p class="text-sm text-gray-500">
                                    Open a new outpatient, emergency, inpatient or follow-up encounter.
                                </p>

                                <span class="inline-block mt-4 text-xs font-semibold text-green-700 bg-green-100 px-3 py-1 rounded-full">
                                    Available
                                </span>
                            </a>
                        @endif

                        {{-- VITAL SIGNS --}}
                        @if($canRecordVitals)
                            <div class="block bg-white rounded-xl border border-gray-200 shadow-sm p-5">

                                <div class="flex items-center gap-3 mb-3">
                                    <div class="bg-purple-100 text-purple-700 p-3 rounded-lg text-xl">
                                        ❤️
                                    </div>

                                    <h4 class="font-bold text-gray-800">
                                        Clinical Vital Signs
                                    </h4>
                                </div>

                                <p class="text-sm text-gray-500">
                                    Record blood pressure, temperature, pulse, respiratory rate, oxygen saturation, weight and height.
                                </p>

                                @if($canViewClinical)
                                    <a href="{{ route('clinical.encounters.index') }}"
                                       class="inline-block mt-4 text-sm font-semibold text-blue-700 hover:text-blue-900">
                                        Select an encounter to record vitals →
                                    </a>
                                @else
                                    <p class="text-xs text-gray-500 mt-4">
                                        Open an authorised patient encounter to record vital signs.
                                    </p>
                                @endif
                            </div>
                        @endif

                    </div>
                </div>
            @endif

            {{-- OTHER HOSPITAL MODULES --}}
            <div class="mb-8">

                <div class="mb-4">
                    <h3 class="text-lg font-bold text-gray-800">
                        Other Hospital Modules
                    </h3>

                    <p class="text-sm text-gray-500">
                        Electronic services for clinical and administrative departments.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                    @php
                        $modules = [
                            ['🗓️', 'Appointment Management', 'Patient scheduling, appointment booking and follow-up management.'],
                            ['🏥', 'Admission and Wards', 'Patient admission, bed allocation, ward management and discharge.'],
                            ['🧪', 'Laboratory Management', 'Laboratory requests, specimen tracking and test results.'],
                            ['💊', 'Pharmacy Management', 'Prescriptions, medication dispensing and pharmacy records.'],
                            ['🩻', 'Radiology Management', 'Imaging requests, examination records and radiology reports.'],
                            ['💳', 'Billing and Payments', 'Patient billing, payment records and financial transactions.'],
                            ['📁', 'Medical Records', 'Patient medical history, clinical documentation and records management.'],
                            ['📊', 'Reports and Analytics', 'Hospital activity reports, service statistics and operational summaries.'],
                        ];
                    @endphp

                    @foreach($modules as $module)
                        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">

                            <div class="flex items-center gap-3 mb-3">
                                <div class="bg-gray-100 p-3 rounded-lg text-xl">
                                    {{ $module[0] }}
                                </div>

                                <h4 class="font-bold text-gray-800">
                                    {{ $module[1] }}
                                </h4>
                            </div>

                            <p class="text-sm text-gray-500">
                                {{ $module[2] }}
                            </p>

                            <span class="inline-block mt-4 text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                                Under Development
                            </span>
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- ADMINISTRATION --}}
            @if($user->hasPermission('users.view'))

                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">

                    <h3 class="text-lg font-bold text-gray-800 mb-2">
                        Administration
                    </h3>

                    <p class="text-sm text-gray-500 mb-5">
                        Manage authorised system users and staff access.
                    </p>

                    <a href="{{ route('admin.staff.index') }}"
                       class="inline-flex items-center gap-2 bg-blue-800 hover:bg-blue-900 text-white text-sm font-semibold px-5 py-3 rounded-lg transition">

                        Manage Staff Accounts →
                    </a>

                </div>

            @endif

            {{-- SECURITY NOTICE --}}
            <div class="mt-8 bg-blue-50 border border-blue-100 rounded-lg p-4">

                <p class="text-sm font-semibold text-blue-900">
                    🔒 Information Security Notice
                </p>

                <p class="text-xs text-blue-800 mt-2 leading-relaxed">
                    Access to patient records and other confidential hospital information
                    must be limited to authorised personnel according to their assigned
                    roles and permissions. All users are responsible for protecting
                    patient confidentiality.
                </p>

            </div>

            <div class="mt-6 text-center text-xs text-gray-400">
                FMC BKD Electronic Medical Records System
                &copy; {{ date('Y') }}
            </div>

        </div>
    </div>

</x-app-layout>
