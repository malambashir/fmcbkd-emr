
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Patient Profile</h2>
                <p class="text-sm text-gray-500 mt-1">
                    FMC BKD Electronic Medical Records System
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('patients.index') }}"
                   class="px-4 py-2 border border-gray-300 rounded-lg text-sm
                          text-gray-700 hover:bg-gray-100">
                    Back to Directory
                </a>

                @if(auth()->user()->hasPermission('patients.update'))
                    <a href="{{ route('patients.edit', $patient) }}"
                       class="px-4 py-2 bg-blue-700 text-white rounded-lg
                              text-sm hover:bg-blue-800">
                        Edit Patient
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200
                            text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Patient Identification --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
                <div class="p-6 flex flex-col md:flex-row md:items-center
                            md:justify-between gap-4">

                    <div>
                        <p class="text-xs uppercase tracking-wider
                                  text-gray-500 font-bold">
                            Hospital Number
                        </p>

                        <h1 class="text-2xl font-bold text-blue-800 mt-1">
                            {{ $patient->hospital_number }}
                        </h1>

                        <h2 class="text-xl font-bold text-gray-800 mt-3">
                            {{ $patient->first_name }}
                            {{ $patient->middle_name }}
                            {{ $patient->last_name }}
                        </h2>
                    </div>

                    <div>
                        <span class="inline-flex px-4 py-2 rounded-full
                            text-sm font-semibold
                            {{ $patient->status === 'active'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($patient->status) }} Patient
                        </span>
                    </div>
                </div>
            </div>

            {{-- Biodata --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-bold text-gray-800">
                        1. Patient Biodata
                    </h3>
                </div>

                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    <div>
                        <p class="text-xs text-gray-500">First Name</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->first_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Middle Name</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->middle_name ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Last Name</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->last_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Date of Birth</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->date_of_birth?->format('d M Y') ?? 'Not recorded' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Age</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->age !== null
                                ? $patient->age . ' years'
                                : 'Not recorded' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Sex</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ ucfirst($patient->sex) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Marital Status</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->marital_status ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Occupation</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->occupation ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Nationality</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->nationality }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Contact Information --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-bold text-gray-800">
                        2. Contact Information
                    </h3>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div>
                        <p class="text-xs text-gray-500">Phone Number</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->phone }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Alternate Phone</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->alternate_phone ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Email Address</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->email ?: 'Not provided' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Residential Address --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-bold text-gray-800">
                        3. Residential Address
                    </h3>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div class="md:col-span-3">
                        <p class="text-xs text-gray-500">Residential Address</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->residential_address ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">State</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->state ?: 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Local Government Area</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->lga ?: 'Not provided' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Next of Kin --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-bold text-gray-800">
                        4. Next of Kin / Emergency Contact
                    </h3>
                </div>

                <div class="p-6">

                    @forelse($patient->nextOfKin as $kin)

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div>
                                <p class="text-xs text-gray-500">Full Name</p>
                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $kin->full_name }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Relationship</p>
                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $kin->relationship }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Phone Number</p>
                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $kin->phone }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Alternate Phone</p>
                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $kin->alternate_phone ?: 'Not provided' }}
                                </p>
                            </div>

                            <div class="md:col-span-2">
                                <p class="text-xs text-gray-500">Address</p>
                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $kin->address ?: 'Not provided' }}
                                </p>
                            </div>

                            @if($kin->is_primary)
                                <div class="md:col-span-2">
                                    <span class="inline-flex px-3 py-1 rounded-full
                                                 bg-green-100 text-green-700
                                                 text-xs font-semibold">
                                        Primary Next of Kin
                                    </span>
                                </div>
                            @endif

                        </div>

                    @empty

                        <p class="text-sm text-gray-500">
                            No next-of-kin information recorded.
                        </p>

                    @endforelse

                </div>
            </div>

            {{-- Registration Information --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">

                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="font-bold text-gray-800">
                        5. Registration Information
                    </h3>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-xs text-gray-500">Registration Date</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->created_at?->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Registered By</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            {{ $patient->registeredBy?->name ?? 'Unavailable' }}
                        </p>
                    </div>

                </div>
            </div>

            <div class="mt-6 text-center text-xs text-gray-400">
                FMC BKD Electronic Medical Records System
            </div>

        </div>
    </div>
</x-app-layout>
