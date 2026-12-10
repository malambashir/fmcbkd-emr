
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Clinical Encounter Directory
            </h2>

            @if(auth()->user()->hasPermission('consultations.create'))
                <a href="{{ route('clinical.encounters.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                    + New Consultation
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Patient Consultations
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        View and manage authorized clinical encounters.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Encounter Number
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Patient
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Encounter Date
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Type
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Attending Staff
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Status
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    Action
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @forelse($encounters as $encounter)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 text-sm font-medium text-blue-700">
                                        {{ $encounter->encounter_number }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        {{ $encounter->patient->first_name }}
                                        {{ $encounter->patient->middle_name }}
                                        {{ $encounter->patient->last_name }}

                                        <div class="text-xs text-gray-500">
                                            Hospital No:
                                            {{ $encounter->patient->hospital_number }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $encounter->encounter_date?->format('d M Y, h:i A') }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ ucwords(str_replace('_', ' ', $encounter->encounter_type)) }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $encounter->attendingUser->name ?? 'N/A' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        @php
                                            $statusClasses = [
                                                'open' => 'bg-blue-100 text-blue-800',
                                                'in_progress' => 'bg-yellow-100 text-yellow-800',
                                                'completed' => 'bg-green-100 text-green-800',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                            ];
                                        @endphp

                                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$encounter->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ ucwords(str_replace('_', ' ', $encounter->status)) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <div class="flex flex-col items-center gap-2">

                                            @if(
                                                in_array($encounter->status, ['open', 'in_progress'])
                                                && (int) $encounter->attending_user_id === (int) auth()->id()
                                                && auth()->user()->hasPermission('consultations.create')
                                            )
                                                <a href="{{ route('clinical.encounters.create', ['patient_id' => $encounter->patient_id]) }}"
                                                   class="text-green-700 hover:text-green-900 font-semibold text-sm">
                                                    Resume Draft
                                                </a>
                                            @endif

                                            <a href="{{ route('clinical.encounters.show', $encounter) }}"
                                               class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                                View Details
                                            </a>

                                        </div>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                        No clinical encounters have been registered yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t">
                    {{ $encounters->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
