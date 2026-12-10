
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    Patient Management
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Federal Medical Centre Birnin Kudu
                </p>
            </div>

            @if(auth()->user()->hasPermission('patients.create'))
                <a href="{{ route('patients.create') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5
                          bg-blue-700 text-white text-sm font-semibold
                          rounded-lg hover:bg-blue-800 transition">
                    + Register New Patient
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200
                            text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Patient Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-7">

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm font-medium text-gray-500">
                        Total Registered Patients
                    </p>

                    <h3 class="text-3xl font-bold text-blue-800 mt-3">
                        {{ number_format($totalPatients) }}
                    </h3>

                    <p class="text-xs text-gray-400 mt-2">
                        Active patient records
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm font-medium text-gray-500">
                        Patient Directory
                    </p>

                    <h3 class="text-3xl font-bold text-gray-800 mt-3">
                        {{ $patients->total() }}
                    </h3>

                    <p class="text-xs text-gray-400 mt-2">
                        Records matching current search
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm font-medium text-gray-500">
                        Records Per Page
                    </p>

                    <h3 class="text-3xl font-bold text-gray-800 mt-3">
                        {{ $patients->count() }}
                    </h3>

                    <p class="text-xs text-gray-400 mt-2">
                        Currently displayed
                    </p>
                </div>

            </div>

            {{-- Patient Directory --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">

                <div class="p-6 border-b border-gray-200">
                    <div class="flex flex-col lg:flex-row lg:items-center
                                lg:justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-bold text-gray-800">
                                Patient Directory
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Search and manage registered patients.
                            </p>
                        </div>

                        {{-- Search Form --}}
                        <form method="GET"
                              action="{{ route('patients.index') }}"
                              class="flex flex-col sm:flex-row gap-2">

                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Hospital No., name or phone"
                                class="w-full sm:w-72 rounded-lg border-gray-300
                                       focus:border-blue-500 focus:ring-blue-500
                                       text-sm"
                            >

                            <button type="submit"
                                    class="px-5 py-2 bg-blue-700 text-white
                                           rounded-lg hover:bg-blue-800
                                           text-sm font-semibold">
                                Search
                            </button>

                            @if($search)
                                <a href="{{ route('patients.index') }}"
                                   class="px-4 py-2 border border-gray-300
                                          rounded-lg text-sm text-gray-600
                                          hover:bg-gray-50 text-center">
                                    Clear
                                </a>
                            @endif

                        </form>

                    </div>
                </div>

                {{-- Patient Table --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold
                                           text-gray-500 uppercase">
                                    Hospital Number
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold
                                           text-gray-500 uppercase">
                                    Patient Name
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold
                                           text-gray-500 uppercase">
                                    Sex
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold
                                           text-gray-500 uppercase">
                                    Age
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold
                                           text-gray-500 uppercase">
                                    Phone
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-bold
                                           text-gray-500 uppercase">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-center text-xs font-bold
                                           text-gray-500 uppercase">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">

                            @forelse($patients as $patient)

                                <tr class="hover:bg-blue-50 transition">

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-bold text-blue-800">
                                            {{ $patient->hospital_number }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-semibold text-gray-800">
                                            {{ $patient->first_name }}
                                            {{ $patient->middle_name }}
                                            {{ $patient->last_name }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap
                                               text-sm text-gray-600">
                                        {{ ucfirst($patient->sex) }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap
                                               text-sm text-gray-600">
                                        {{ $patient->age !== null
                                            ? $patient->age . ' years'
                                            : 'Not recorded' }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap
                                               text-sm text-gray-600">
                                        {{ $patient->phone }}
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 text-xs font-semibold
                                            rounded-full
                                            {{ $patient->status === 'active'
                                                ? 'bg-green-100 text-green-700'
                                                : 'bg-gray-100 text-gray-600' }}">
                                            {{ ucfirst($patient->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap
                                               text-center">

                                        <div class="flex items-center justify-center gap-3">

                                            @if(auth()->user()->hasPermission('patients.view'))
                                                <a href="{{ route('patients.show', $patient) }}"
                                                   class="text-blue-700 hover:text-blue-900
                                                          text-sm font-semibold">
                                                    View
                                                </a>
                                            @endif

                                            @if(auth()->user()->hasPermission('patients.update'))
                                                <a href="{{ route('patients.edit', $patient) }}"
                                                   class="text-green-700 hover:text-green-900
                                                          text-sm font-semibold">
                                                    Edit
                                                </a>
                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7"
                                        class="px-6 py-12 text-center">

                                        <div class="text-gray-400 text-4xl mb-3">
                                            &#128100;
                                        </div>

                                        <p class="text-gray-700 font-semibold">
                                            No patient records found.
                                        </p>

                                        <p class="text-sm text-gray-500 mt-1">
                                            Register a new patient or change
                                            your search criteria.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="p-5 border-t border-gray-200">
                    {{ $patients->links() }}
                </div>

            </div>

            <div class="mt-6 text-center text-xs text-gray-400">
                FMC BKD Electronic Medical Records System
                | Patient Management
            </div>

        </div>
    </div>
</x-app-layout>
