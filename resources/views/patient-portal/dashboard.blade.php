
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard | FMC Birnin Kudu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

    <header class="bg-blue-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold">FMC Birnin Kudu</h1>
                <p class="text-sm text-blue-200">Patient Online Portal</p>
            </div>

            <form method="POST" action="{{ route('patient-portal.logout') }}">
                @csrf
                <button type="submit"
                    class="bg-white text-blue-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">

        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">
                Welcome, {{ $patient->first_name }}!
            </h2>

            <p class="text-gray-500 mt-1">
                Manage your hospital appointments from your patient portal.
            </p>

            <p class="text-sm text-gray-500 mt-2">
                Hospital Number: {{ $patient->hospital_number }}
            </p>
        </div>

        <!-- Dashboard Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Total Appointments</p>
                <h3 class="text-3xl font-bold text-blue-900 mt-2">
                    {{ $totalAppointments }}
                </h3>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Pending Confirmation</p>
                <h3 class="text-3xl font-bold text-orange-600 mt-2">
                    {{ $pendingAppointments }}
                </h3>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Completed Appointments</p>
                <h3 class="text-3xl font-bold text-green-600 mt-2">
                    {{ $completedAppointments }}
                </h3>
            </div>

        </div>

        <!-- Appointment Actions -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">

            <h3 class="text-lg font-bold text-gray-800 mb-4">
                Appointment Services
            </h3>

            <p class="text-gray-500 mb-4">
                You can request a new appointment through the patient portal.
            </p>

            <span class="inline-block bg-gray-100 text-gray-600 px-4 py-2 rounded-lg">
                Appointment booking coming soon
            </span>

        </div>

        <!-- Upcoming Appointments -->
        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="text-lg font-bold text-gray-800 mb-5">
                Upcoming Appointments
            </h3>

            @forelse ($upcomingAppointments as $appointment)

                <div class="border-b border-gray-200 py-4 last:border-0">

                    <div class="flex flex-col md:flex-row md:justify-between gap-3">

                        <div>
                            <h4 class="font-semibold text-gray-800">
                                {{ $appointment->department->name ?? 'Department not specified' }}
                            </h4>

                            <p class="text-sm text-gray-500 mt-1">
                                Doctor: {{ $appointment->doctor->name ?? 'Not assigned' }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Date:
                                {{ $appointment->appointment_date->format('d M Y') }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Time:
                                {{ \Carbon\Carbon::parse($appointment->start_time)->format('h:i A') }}
                            </p>

                            <p class="text-sm text-gray-500">
                                Reference: {{ $appointment->appointment_reference }}
                            </p>
                        </div>

                        <div>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'confirmed' => 'bg-green-100 text-green-800',
                                    'checked_in' => 'bg-blue-100 text-blue-800',
                                    'waiting' => 'bg-indigo-100 text-indigo-800',
                                    'in_consultation' => 'bg-purple-100 text-purple-800',
                                ];

                                $statusClass = $statusColors[$appointment->status]
                                    ?? 'bg-gray-100 text-gray-700';
                            @endphp

                            <span class="px-3 py-2 rounded-full text-sm font-semibold {{ $statusClass }}">
                                {{ ucwords(str_replace('_', ' ', $appointment->status)) }}
                            </span>
                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center py-8">
                    <p class="text-gray-500">
                        You currently have no upcoming appointments.
                    </p>
                </div>

            @endforelse

        </div>

        <footer class="text-center text-sm text-gray-500 mt-8">
            Federal Medical Centre Birnin Kudu
            <br>
            Patient Online Portal
        </footer>

    </main>

</body>
</html>
