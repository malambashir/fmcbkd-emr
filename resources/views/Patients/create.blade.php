
<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Register New Patient
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                FMC BKD Electronic Medical Records System
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
{{-- Registration / Duplicate Review Messages --}}
@if (session('warning'))
    <div class="mb-6 rounded-lg border border-amber-300 bg-amber-50 p-4">
        <p class="font-semibold text-amber-800">
            Duplicate Review Submitted
        </p>

        <p class="mt-1 text-sm text-amber-700">
            {{ session('warning') }}
        </p>
    </div>
@endif

@if (session('success'))
    <div class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4">
        <p class="text-sm font-semibold text-green-800">
            {{ session('success') }}
        </p>
    </div>
@endif
            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-50 border border-red-200 p-4">
                    <p class="font-semibold text-red-800 mb-2">
                        Please correct the following errors:
                    </p>

                    <ul class="list-disc list-inside text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('patients.store') }}"
                  id="patientRegistrationForm">

                @csrf

                {{-- RED DUPLICATE PATIENT WARNING --}}
                <div id="duplicateWarning"
                     class="hidden mb-6 rounded-lg border-2 border-red-600 bg-red-50 p-5 shadow-md">

                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-3xl text-red-600">⚠</span>

                        <h3 class="text-lg font-bold text-red-800">
                            POSSIBLE DUPLICATE PATIENT!
                        </h3>
                    </div>

                    <p class="mb-4 text-sm font-medium text-red-800">
                        A patient with similar registration details already
                        exists in the hospital records. Verify carefully
                        before proceeding.
                    </p>

                    <div id="duplicateResults" class="space-y-3"></div>

                    <div class="mt-4 border-t border-red-300 pt-3">
                        <p class="text-sm font-semibold text-red-800">
                            If this is a different patient, you may continue
                            with registration after verification.
                        </p>
                    </div>

                </div>

                {{-- 1. PATIENT BIODATA --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-bold text-gray-800">
                            1. Patient Biodata
                        </h3>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                First Name *
                            </label>

                            <input type="text"
                                   name="first_name"
                                   value="{{ old('first_name') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Middle Name
                            </label>

                            <input type="text"
                                   name="middle_name"
                                   value="{{ old('middle_name') }}"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Last Name *
                            </label>

                            <input type="text"
                                   name="last_name"
                                   value="{{ old('last_name') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Date of Birth
                            </label>

                            <input type="date"
                                   name="date_of_birth"
                                   max="{{ date('Y-m-d') }}"
                                   value="{{ old('date_of_birth') }}"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Sex *
                            </label>

                            <select name="sex"
                                    required
                                    class="w-full rounded-lg border-gray-300">

                                <option value="">Select sex</option>

                                <option value="male" @selected(old('sex') === 'male')>
                                    Male
                                </option>

                                <option value="female" @selected(old('sex') === 'female')>
                                    Female
                                </option>

                                <option value="other" @selected(old('sex') === 'other')>
                                    Other
                                </option>

                                <option value="unknown" @selected(old('sex') === 'unknown')>
                                    Unknown
                                </option>

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Marital Status
                            </label>

                            <select name="marital_status"
                                    class="w-full rounded-lg border-gray-300">

                                <option value="">Select status</option>

                                @foreach (['Single', 'Married', 'Divorced', 'Widowed', 'Separated'] as $status)
                                    <option value="{{ $status }}"
                                        @selected(old('marital_status') === $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Occupation
                            </label>

                            <input type="text"
                                   name="occupation"
                                   value="{{ old('occupation') }}"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Nationality *
                            </label>

                            <input type="text"
                                   name="nationality"
                                   value="{{ old('nationality', 'Nigerian') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>
                </div>

                {{-- 2. CONTACT INFORMATION --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-bold text-gray-800">
                            2. Contact Information
                        </h3>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Phone Number *
                            </label>

                            <input type="tel"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Alternate Phone
                            </label>

                            <input type="tel"
                                   name="alternate_phone"
                                   value="{{ old('alternate_phone') }}"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>
                </div>

                {{-- 3. RESIDENTIAL ADDRESS --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-bold text-gray-800">
                            3. Residential Address
                        </h3>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Residential Address
                            </label>

                            <textarea name="residential_address"
                                      rows="3"
                                      class="w-full rounded-lg border-gray-300">{{ old('residential_address') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                State
                            </label>

                            <input type="text"
                                   name="state"
                                   value="{{ old('state') }}"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Local Government Area
                            </label>

                            <input type="text"
                                   name="lga"
                                   value="{{ old('lga') }}"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>
                </div>

                {{-- 4. NEXT OF KIN --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-bold text-gray-800">
                            4. Next of Kin / Emergency Contact
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Provide one primary contact for emergencies.
                        </p>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Full Name *
                            </label>

                            <input type="text"
                                   name="next_of_kin[0][full_name]"
                                   value="{{ old('next_of_kin.0.full_name') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Relationship to Patient *
                            </label>

                            <select name="next_of_kin[0][relationship]"
                                    required
                                    class="w-full rounded-lg border-gray-300">

                                <option value="">Select relationship</option>

                                @foreach (['Spouse', 'Father', 'Mother', 'Son', 'Daughter', 'Brother', 'Sister', 'Guardian', 'Other'] as $relationship)

                                    <option value="{{ $relationship }}"
                                        @selected(old('next_of_kin.0.relationship') === $relationship)>
                                        {{ $relationship }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Phone Number *
                            </label>

                            <input type="tel"
                                   name="next_of_kin[0][phone]"
                                   value="{{ old('next_of_kin.0.phone') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Alternative Phone
                            </label>

                            <input type="tel"
                                   name="next_of_kin[0][alternate_phone]"
                                   value="{{ old('next_of_kin.0.alternate_phone') }}"
                                   class="w-full rounded-lg border-gray-300">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Residential Address
                            </label>

                            <textarea name="next_of_kin[0][address]"
                                      rows="2"
                                      class="w-full rounded-lg border-gray-300">{{ old('next_of_kin.0.address') }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <span class="inline-flex items-center px-3 py-2 rounded-lg bg-green-50 text-green-700 text-sm font-semibold">
                                Primary Next of Kin
                            </span>
                        </div>

                    </div>
                </div>

                {{-- FORM ACTIONS --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3">

                    <a href="{{ route('patients.index') }}"
                       class="px-6 py-3 text-center border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-7 py-3 bg-blue-700 text-white font-semibold rounded-lg hover:bg-blue-800">
                        Register Patient
                    </button>

                </div>

                <p class="text-xs text-gray-500 mt-4">
                    * Required fields. Hospital number will be generated automatically.
                </p>

            </form>

        </div>
    </div>

    {{-- PATIENT DUPLICATE DETECTION SCRIPT --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const form = document.getElementById('patientRegistrationForm');
        const warning = document.getElementById('duplicateWarning');
        const results = document.getElementById('duplicateResults');

        if (!form || !warning || !results) {
            return;
        }

        const firstName = form.querySelector('[name="first_name"]');
        const lastName = form.querySelector('[name="last_name"]');
        const dob = form.querySelector('[name="date_of_birth"]');
        const phone = form.querySelector('[name="phone"]');

        let timer;
        let controller;

        const existingPatientUrlTemplate = @json(
            route('patients.duplicate-existing', ['patient' => '__PATIENT_ID__'])
        );

        const csrfToken = @json(csrf_token());

        function hideWarning() {
            warning.classList.add('hidden');
            results.replaceChildren();
        }

        function formatDate(dateValue) {

            if (!dateValue) {
                return 'Not recorded';
            }

            const date = new Date(dateValue);

            if (isNaN(date.getTime())) {
                return 'Not recorded';
            }

            return date.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric',
                timeZone: 'UTC'
            });
        }

        function createExistingPatientForm(patient) {

            const existingForm = document.createElement('form');

            existingForm.method = 'POST';

            existingForm.action = existingPatientUrlTemplate.replace(
                '__PATIENT_ID__',
                encodeURIComponent(patient.id)
            );

            existingForm.className = 'mt-3';

            const tokenInput = document.createElement('input');

            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken;

            const submitButton = document.createElement('button');

            submitButton.type = 'submit';

            submitButton.className =
                'inline-block rounded-md bg-red-700 px-4 py-2 text-sm font-semibold text-white hover:bg-red-800';

            submitButton.textContent = 'Open Existing Patient Record';

            existingForm.append(tokenInput, submitButton);

            return existingForm;
        }

        async function checkDuplicates() {

            const first = firstName.value.trim();
            const last = lastName.value.trim();
            const phoneValue = phone.value.trim();

            if (!first || !last || !phoneValue) {

                if (controller) {
                    controller.abort();
                }

                hideWarning();
                return;
            }

            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            const currentController = controller;

            const data = new FormData();

            data.append('first_name', first);
            data.append('last_name', last);
            data.append('phone', phoneValue);
            data.append('date_of_birth', dob.value);

            try {

                const response = await fetch(
                    @json(route('patients.check-duplicate')),
                    {
                        method: 'POST',

                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },

                        body: data,
                        signal: currentController.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Duplicate check failed.');
                }

                const result = await response.json();

                if (controller !== currentController) {
                    return;
                }

                results.replaceChildren();

                if (
                    result.duplicates_found &&
                    result.patients &&
                    result.patients.length > 0
                ) {

                    result.patients.forEach(function (patient) {

                        const card = document.createElement('div');

                        card.className =
                            'rounded-lg border border-red-300 bg-white p-4 mb-3';

                        const name = [
                            patient.first_name,
                            patient.middle_name,
                            patient.last_name
                        ].filter(Boolean).join(' ');

                        const patientName = document.createElement('p');

                        patientName.className =
                            'font-bold text-red-900 text-base mb-2';

                        patientName.textContent = name;

                        const hospitalNumber = document.createElement('p');

                        hospitalNumber.className =
                            'text-sm text-gray-800';

                        hospitalNumber.textContent =
                            'Hospital Number: ' +
                            (patient.hospital_number || 'Not assigned');

                        const patientPhone = document.createElement('p');

                        patientPhone.className =
                            'text-sm text-gray-800';

                        patientPhone.textContent =
                            'Phone: ' +
                            (patient.phone || 'Not recorded');

                        const patientDob = document.createElement('p');

                        patientDob.className =
                            'text-sm text-gray-800 mb-3';

                        patientDob.textContent =
                            'Date of Birth: ' +
                            formatDate(patient.date_of_birth);

                        const existingPatientForm =
                            createExistingPatientForm(patient);

                        card.append(
                            patientName,
                            hospitalNumber,
                            patientPhone,
                            patientDob,
                            existingPatientForm
                        );

                        results.appendChild(card);

                    });

                    warning.classList.remove('hidden');

                } else {

                    hideWarning();

                }

            } catch (error) {

                if (error.name !== 'AbortError') {
                    console.error('Duplicate check error:', error);
                }

            }
        }

        [firstName, lastName, dob, phone].forEach(function (field) {

            field.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(checkDuplicates, 600);
            });

            field.addEventListener('change', function () {
                clearTimeout(timer);
                checkDuplicates();
            });

        });

    });
    </script>

</x-app-layout>
