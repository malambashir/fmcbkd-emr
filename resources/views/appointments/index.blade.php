
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Appointment Management
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Federal Medical Centre Birnin Kudu
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-5 p-4 bg-green-50 border border-green-200
                            text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="mb-5 p-4 bg-red-50 border border-red-200
                            text-red-700 rounded-lg">
                    <p class="font-semibold mb-2">
                        Please correct the following:
                    </p>
                    <ul class="list-disc pl-5 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-7">

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm font-medium text-gray-500">
                        Total Appointments
                    </p>
                    <h3 class="text-3xl font-bold text-blue-800 mt-3">
                        {{ number_format($totalAppointments) }}
                    </h3>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm font-medium text-gray-500">
                        Pending Appointments
                    </p>
                    <h3 class="text-3xl font-bold text-yellow-600 mt-3">
                        {{ number_format($pendingAppointments) }}
                    </h3>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <p class="text-sm font-medium text-gray-500">
                        Today's Appointments
                    </p>
                    <h3 class="text-3xl font-bold text-green-700 mt-3">
                        {{ number_format($todayAppointments) }}
                    </h3>
                </div>

            </div>

            {{-- Appointment Directory --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">

                <div class="p-6 border-b border-gray-200">

                    <div class="flex flex-col sm:flex-row sm:items-center
                                sm:justify-between gap-3">

                        <div>
                            <h3 class="text-lg font-bold text-gray-800">
                                Appointment Directory
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Search, review and manage registered appointments.
                            </p>
                        </div>

                        @if(auth()->user()->hasPermission('appointments.create'))
                            <a href="{{ route('appointments.create') }}"
                               class="inline-flex items-center justify-center px-5 py-2.5
                                      bg-blue-700 text-white rounded-lg
                                      hover:bg-blue-800 text-sm font-semibold">
                                + New Appointment
                            </a>
                        @endif

                    </div>

                    {{-- Search and Filters --}}
                    <form method="GET"
                          action="{{ route('appointments.index') }}"
                          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-5">

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Reference, patient or doctor"
                            class="rounded-lg border-gray-300 text-sm
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        <select name="status"
                                class="rounded-lg border-gray-300 text-sm
                                       focus:border-blue-500 focus:ring-blue-500">

                            <option value="">All Statuses</option>
                            <option value="pending" @selected($status === 'pending')>Pending</option>
                            <option value="confirmed" @selected($status === 'confirmed')>Confirmed</option>
                            <option value="checked_in" @selected($status === 'checked_in')>Checked In</option>
                            <option value="waiting" @selected($status === 'waiting')>Waiting</option>
                            <option value="in_consultation" @selected($status === 'in_consultation')>In Consultation</option>
                            <option value="completed" @selected($status === 'completed')>Completed</option>
                            <option value="cancelled" @selected($status === 'cancelled')>Cancelled</option>
                            <option value="no_show" @selected($status === 'no_show')>No Show</option>
                            <option value="rescheduled" @selected($status === 'rescheduled')>Rescheduled</option>
                            <option value="rejected" @selected($status === 'rejected')>Rejected</option>

                        </select>

                        <input
                            type="date"
                            name="appointment_date"
                            value="{{ $appointmentDate }}"
                            class="rounded-lg border-gray-300 text-sm
                                   focus:border-blue-500 focus:ring-blue-500"
                        >

                        <div class="flex gap-2">

                            <button type="submit"
                                    class="flex-1 px-4 py-2 bg-blue-700
                                           text-white rounded-lg hover:bg-blue-800
                                           text-sm font-semibold">
                                Search
                            </button>

                            <a href="{{ route('appointments.index') }}"
                               class="px-4 py-2 border border-gray-300
                                      rounded-lg text-sm text-gray-600
                                      hover:bg-gray-50">
                                Clear
                            </a>

                        </div>

                    </form>
                </div>

                {{-- Appointment Table --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                    Reference
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                    Patient
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                    Doctor
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                    Department
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                    Date & Time
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                    Source
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                    Status
                                </th>
                                <th class="px-5 py-4 text-left text-xs font-bold text-gray-500 uppercase">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">

                            @forelse($appointments as $appointment)

                                <tr class="hover:bg-blue-50 transition">

                                    {{-- Reference --}}
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="font-bold text-blue-800">
                                            {{ $appointment->appointment_reference }}
                                        </span>
                                    </td>

                                    {{-- Patient --}}
                                    <td class="px-5 py-4">
                                        @if($appointment->patient)
                                            <div class="font-semibold text-gray-800">
                                                {{ $appointment->patient->first_name }}
                                                {{ $appointment->patient->middle_name }}
                                                {{ $appointment->patient->last_name }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ $appointment->patient->hospital_number ?? 'No hospital number' }}
                                            </div>
                                        @else
                                            <span class="text-gray-400">
                                                Patient record unavailable
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Doctor --}}
                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $appointment->doctor?->name ?? 'Not assigned' }}
                                    </td>

                                    {{-- Department --}}
                                    <td class="px-5 py-4 text-sm text-gray-700">
                                        {{ $appointment->department?->name ?? 'Not specified' }}
                                    </td>

                                    {{-- Date and Time --}}
                                    <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-700">
                                        <div>
                                            {{ $appointment->appointment_date?->format('d M Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($appointment->start_time)->format('g:i A') }}
                                            -
                                            {{ \Carbon\Carbon::parse($appointment->end_time)->format('g:i A') }}
                                        </div>
                                    </td>

                                    {{-- Source --}}
                                    <td class="px-5 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ ucfirst(str_replace('_', ' ', $appointment->booking_source)) }}
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-5 py-4 whitespace-nowrap">

                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                'confirmed' => 'bg-green-100 text-green-800',
                                                'checked_in' => 'bg-blue-100 text-blue-800',
                                                'waiting' => 'bg-indigo-100 text-indigo-800',
                                                'in_consultation' => 'bg-purple-100 text-purple-800',
                                                'completed' => 'bg-gray-100 text-gray-700',
                                                'cancelled' => 'bg-red-100 text-red-800',
                                                'no_show' => 'bg-orange-100 text-orange-800',
                                                'rescheduled' => 'bg-cyan-100 text-cyan-800',
                                                'rejected' => 'bg-red-100 text-red-800',
                                            ];

                                            $statusClass = $statusColors[$appointment->status]
                                                ?? 'bg-gray-100 text-gray-700';
                                        @endphp

                                        <span class="px-3 py-1 text-xs font-semibold
                                                     rounded-full {{ $statusClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                        </span>

                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-5 py-4 whitespace-nowrap">

                                        <div class="flex flex-col gap-2 min-w-32">

                                            {{-- Confirm --}}
                                            @if(
                                                $appointment->status === 'pending' &&
                                                auth()->user()->hasPermission('appointments.confirm')
                                            )

                                                <form method="POST"
                                                      action="{{ route('appointments.confirm', $appointment) }}"
                                                      onsubmit="return confirm('Are you sure you want to confirm this appointment?');">

                                                    @csrf

                                                    <button type="submit"
                                                            class="w-full px-3 py-2 bg-green-600
                                                                   text-white rounded-md
                                                                   hover:bg-green-700 text-xs font-semibold">
                                                        Confirm
                                                    </button>

                                                </form>

                                            @endif

                                            {{-- Cancel --}}
                                            @if(
                                                in_array($appointment->status, ['pending', 'confirmed'], true) &&
                                                auth()->user()->hasPermission('appointments.cancel')
                                            )

                                                <details class="text-xs">

                                                    <summary class="cursor-pointer px-3 py-2
                                                                    bg-red-600 text-white
                                                                    rounded-md hover:bg-red-700
                                                                    text-center font-semibold">
                                                        Cancel
                                                    </summary>

                                                    <form method="POST"
                                                          action="{{ route('appointments.cancel', $appointment) }}"
                                                          class="mt-2 p-3 bg-red-50 border
                                                                 border-red-200 rounded-lg">

                                                        @csrf

                                                        <label class="block font-semibold
                                                                      text-gray-700 mb-2">
                                                            Cancellation Reason
                                                        </label>

                                                        <textarea
                                                            name="cancellation_reason"
                                                            rows="3"
                                                            maxlength="500"
                                                            required
                                                            class="w-full rounded-md border-gray-300
                                                                   text-xs focus:border-red-500
                                                                   focus:ring-red-500"
                                                            placeholder="Enter reason for cancellation"
                                                        ></textarea>

                                                        <button type="submit"
                                                                onclick="return confirm('Are you sure you want to cancel this appointment?');"
                                                                class="mt-2 w-full px-3 py-2
                                                                       bg-red-700 text-white
                                                                       rounded-md hover:bg-red-800
                                                                       text-xs font-semibold">
                                                            Confirm Cancellation
                                                        </button>

                                                    </form>

                                                </details>

                                            @endif

                                            @if(
                                                !(
                                                    ($appointment->status === 'pending' &&
                                                     auth()->user()->hasPermission('appointments.confirm')) ||
                                                    (in_array($appointment->status, ['pending', 'confirmed'], true) &&
                                                     auth()->user()->hasPermission('appointments.cancel'))
                                                )
                                            )
                                                <span class="text-xs text-gray-400">
                                                    No actions available
                                                </span>
                                            @endif

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="text-gray-400 text-4xl mb-3">
                                            &#128197;
                                        </div>
                                        <p class="text-gray-700 font-semibold">
                                            No appointments found.
                                        </p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Appointments will appear here when registered.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Pagination --}}
                <div class="p-5 border-t border-gray-200">
                    {{ $appointments->links() }}
                </div>

            </div>

            <div class="mt-6 text-center text-xs text-gray-400">
                FMC BKD Electronic Medical Records System
                | Appointment Management
            </div>

        </div>
    </div>

</x-app-layout>
