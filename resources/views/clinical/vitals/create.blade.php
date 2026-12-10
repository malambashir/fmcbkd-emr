
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800">
                    Record Patient Vital Signs
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Encounter: {{ $encounter->encounter_number }}
                </p>
            </div>

            <a href="{{ route('clinical.encounters.show', $encounter) }}"
               class="text-gray-600 hover:text-gray-900 text-sm">
                Back to Encounter
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if($errors->any())
                <div class="mb-5 p-4 bg-red-100 text-red-800 rounded-lg">
                    <strong>Please correct the following errors:</strong>
                    <ul class="list-disc list-inside mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Patient Information -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-3">
                    Patient Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Patient Name:</span>
                        <p class="font-semibold text-gray-800">
                            {{ $encounter->patient->first_name }}
                            {{ $encounter->patient->middle_name }}
                            {{ $encounter->patient->last_name }}
                        </p>
                    </div>

                    <div>
                        <span class="text-gray-500">Hospital Number:</span>
                        <p class="font-semibold text-gray-800">
                            {{ $encounter->patient->hospital_number }}
                        </p>
                    </div>

                    <div>
                        <span class="text-gray-500">Sex:</span>
                        <p class="font-semibold text-gray-800">
                            {{ ucfirst($encounter->patient->sex) }}
                        </p>
                    </div>

                    <div>
                        <span class="text-gray-500">Encounter Date:</span>
                        <p class="font-semibold text-gray-800">
                            {{ $encounter->encounter_date?->format('d M Y, h:i A') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Vital Signs Form -->
            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-2">
                    Vital Signs Assessment
                </h3>

                <p class="text-sm text-gray-500 mb-6">
                    Enter the patient's measured observations. Leave any
                    unmeasured field blank.
                </p>

                <form method="POST"
                      action="{{ route('clinical.vitals.store', $encounter) }}">

                    @csrf

                    <!-- Basic Observations -->
                    <h4 class="font-semibold text-gray-700 border-b pb-2 mb-4">
                        Basic Observations
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-7">

                        <div>
                            <label for="temperature"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Temperature (°C)
                            </label>
                            <input type="number"
                                   step="0.1"
                                   min="25"
                                   max="45"
                                   name="temperature"
                                   id="temperature"
                                   value="{{ old('temperature') }}"
                                   placeholder="e.g. 36.5"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="pulse_rate"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Pulse Rate (beats/min)
                            </label>
                            <input type="number"
                                   min="20"
                                   max="250"
                                   name="pulse_rate"
                                   id="pulse_rate"
                                   value="{{ old('pulse_rate') }}"
                                   placeholder="e.g. 80"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="respiratory_rate"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Respiratory Rate (breaths/min)
                            </label>
                            <input type="number"
                                   min="5"
                                   max="80"
                                   name="respiratory_rate"
                                   id="respiratory_rate"
                                   value="{{ old('respiratory_rate') }}"
                                   placeholder="e.g. 18"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="oxygen_saturation"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Oxygen Saturation (SpO₂ %)
                            </label>
                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   name="oxygen_saturation"
                                   id="oxygen_saturation"
                                   value="{{ old('oxygen_saturation') }}"
                                   placeholder="e.g. 98"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                    </div>

                    <!-- Blood Pressure -->
                    <h4 class="font-semibold text-gray-700 border-b pb-2 mb-4">
                        Blood Pressure
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-7">

                        <div>
                            <label for="blood_pressure_systolic"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Systolic (mmHg)
                            </label>
                            <input type="number"
                                   min="40"
                                   max="300"
                                   name="blood_pressure_systolic"
                                   id="blood_pressure_systolic"
                                   value="{{ old('blood_pressure_systolic') }}"
                                   placeholder="e.g. 120"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="blood_pressure_diastolic"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Diastolic (mmHg)
                            </label>
                            <input type="number"
                                   min="20"
                                   max="200"
                                   name="blood_pressure_diastolic"
                                   id="blood_pressure_diastolic"
                                   value="{{ old('blood_pressure_diastolic') }}"
                                   placeholder="e.g. 80"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                    </div>

                    <!-- Anthropometric Measurements -->
                    <h4 class="font-semibold text-gray-700 border-b pb-2 mb-4">
                        Anthropometric Measurements
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-7">

                        <div>
                            <label for="weight"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Weight (kg)
                            </label>
                            <input type="number"
                                   step="0.01"
                                   min="0.1"
                                   max="500"
                                   name="weight"
                                   id="weight"
                                   value="{{ old('weight') }}"
                                   placeholder="e.g. 70"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="height"
                                   class="block text-sm font-medium text-gray-700 mb-1">
                                Height (cm)
                            </label>
                            <input type="number"
                                   step="0.01"
                                   min="20"
                                   max="250"
                                   name="height"
                                   id="height"
                                   value="{{ old('height') }}"
                                   placeholder="e.g. 175"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                    </div>

                    <div class="mb-7 p-4 bg-blue-50 rounded-lg">
                        <p class="text-sm font-semibold text-blue-800">
                            BMI (Body Mass Index)
                        </p>
                        <p class="text-sm text-blue-700 mt-1">
                            BMI will be calculated automatically after you
                            submit the patient's weight and height.
                        </p>
                    </div>

                    <!-- Additional Observations -->
                    <h4 class="font-semibold text-gray-700 border-b pb-2 mb-4">
                        Additional Clinical Observations
                    </h4>

                    <div class="mb-7">
                        <label for="additional_observations"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Observations / Comments
                        </label>

                        <textarea name="additional_observations"
                                  id="additional_observations"
                                  rows="4"
                                  maxlength="5000"
                                  placeholder="Enter any additional clinical observations..."
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('additional_observations') }}</textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end gap-3 flex-wrap border-t pt-5">

                        <a href="{{ route('clinical.encounters.show', $encounter) }}"
                           class="px-5 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-6 py-2 rounded-lg bg-blue-700 hover:bg-blue-800 text-white font-semibold">
                            Save Vital Signs
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
