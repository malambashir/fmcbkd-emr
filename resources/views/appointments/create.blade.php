<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Register New Appointment
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Federal Medical Centre Birnin Kudu
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

                <form method="GET" action="{{ route('appointments.create') }}"
                      class="mb-8 border-b border-gray-200 pb-6">

                    <h3 class="font-bold text-gray-800 mb-4">
                        Find Available Clinic Slots
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Department
                            </label>

                            <select name="department_id" required
                                    class="w-full rounded-lg border-gray-300">
                                <option value="">Select Department</option>

                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}"
                                        @selected(request('department_id') == $department->id)>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Doctor
                            </label>

                            <select name="doctor_id" required
                                    class="w-full rounded-lg border-gray-300">
                                <option value="">Select Doctor</option>

                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}"
                                        @selected(request('doctor_id') == $doctor->id)>
                                        {{ $doctor->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Appointment Date
                            </label>

                            <input type="date"
                                   name="appointment_date"
                                   min="{{ now()->format('Y-m-d') }}"
                                   value="{{ request('appointment_date') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>

                    <button type="submit"
                            class="mt-4 px-6 py-2.5 bg-blue-700 text-white
                                   rounded-lg hover:bg-blue-800 font-semibold">
                        Check Available Slots
                    </button>

                </form>

                @if(request()->filled('appointment_date')
                    && request()->filled('doctor_id')
                    && request()->filled('department_id'))

                    <div class="mb-8">

                        <h3 class="font-bold text-gray-800 mb-3">
                            Available Appointment Times
                        </h3>

                        @if(count($availableSlots) > 0)

                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">

                                @foreach($availableSlots as $slot)
                                    <div class="border border-green-200 bg-green-50
                                                rounded-lg p-3 text-center">

                                        <div class="font-bold text-green-800">
                                            {{ \Carbon\Carbon::parse($slot['start_time'])->format('g:i A') }}
                                        </div>

                                        <div class="text-xs text-gray-500">
                                            Until
                                            {{ \Carbon\Carbon::parse($slot['end_time'])->format('g:i A') }}
                                        </div>

                                    </div>
                                @endforeach

                            </div>

                        @else

                            <div class="p-4 bg-yellow-50 border border-yellow-200
                                        text-yellow-800 rounded-lg">
                                No available appointment slots were found for
                                the selected doctor and date.
                            </div>

                        @endif

                    </div>

                @endif

                <div class="border-t border-gray-200 pt-6">

                    <h3 class="font-bold text-gray-800 mb-4">
                        Appointment Details
                    </h3>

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

                    <form method="POST" action="{{ route('appointments.store') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Select Patient
                                </label>

                                <select name="patient_id" required
                                        class="w-full rounded-lg border-gray-300">
                                    <option value="">Select Registered Patient</option>

                                    @foreach($patients as $patient)
                                        <option value="{{ $patient->id }}"
                                            @selected(old('patient_id') == $patient->id)>
                                            {{ $patient->hospital_number }}
                                            -
                                            {{ $patient->first_name }}
                                            {{ $patient->middle_name }}
                                            {{ $patient->last_name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('patient_id')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Department
                                </label>

                                <select name="department_id" required
                                        class="w-full rounded-lg border-gray-300">
                                    <option value="">Select Department</option>

                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}"
                                            @selected(old('department_id', request('department_id')) == $department->id)>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('department_id')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Doctor
                                </label>

                                <select name="doctor_id" required
                                        class="w-full rounded-lg border-gray-300">
                                    <option value="">Select Doctor</option>

                                    @foreach($doctors as $doctor)
                                        <option value="{{ $doctor->id }}"
                                            @selected(old('doctor_id', request('doctor_id')) == $doctor->id)>
                                            {{ $doctor->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('doctor_id')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Appointment Date
                                </label>

                                <input type="date"
                                       name="appointment_date"
                                       min="{{ now()->format('Y-m-d') }}"
                                       value="{{ old('appointment_date', request('appointment_date')) }}"
                                       required
                                       class="w-full rounded-lg border-gray-300">

                                @error('appointment_date')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Available Time
                                </label>

                                <select name="start_time" required
                                        class="w-full rounded-lg border-gray-300">

                                    <option value="">Select Available Time</option>

                                    @foreach($availableSlots as $slot)
                                        <option value="{{ $slot['start_time'] }}"
                                            @selected(old('start_time') == $slot['start_time'])>
                                            {{ \Carbon\Carbon::parse($slot['start_time'])->format('g:i A') }}
                                            -
                                            {{ \Carbon\Carbon::parse($slot['end_time'])->format('g:i A') }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('start_time')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Reason for Visit
                                </label>

                                <textarea name="reason_for_visit"
                                          rows="3"
                                          maxlength="500"
                                          class="w-full rounded-lg border-gray-300"
                                          placeholder="Enter reason for appointment">{{ old('reason_for_visit') }}</textarea>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Additional Notes
                                </label>

                                <textarea name="additional_notes"
                                          rows="3"
                                          class="w-full rounded-lg border-gray-300"
                                          placeholder="Optional additional information">{{ old('additional_notes') }}</textarea>
                            </div>

                        </div>

                        <div class="mt-7 flex flex-col sm:flex-row gap-3">

                            <button type="submit"
                                    class="px-6 py-3 bg-blue-700 text-white
                                           rounded-lg hover:bg-blue-800
                                           font-semibold">
                                Register Appointment
                            </button>

                            <a href="{{ route('appointments.index') }}"
                               class="px-6 py-3 border border-gray-300
                                      text-gray-700 rounded-lg text-center
                                      hover:bg-gray-50">
                                Cancel
                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
