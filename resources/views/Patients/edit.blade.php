
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold text-gray-800">
                Edit Patient Information
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                FMC BKD Electronic Medical Records System
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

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

            @php
                $kin = $patient->nextOfKin->first();
            @endphp

            <form method="POST" action="{{ route('patients.update', $patient) }}">
                @csrf
                @method('PUT')

                {{-- Permanent Hospital Number --}}
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 mb-6">
                    <p class="text-xs font-bold uppercase text-blue-700">
                        Permanent Hospital Number
                    </p>
                    <p class="text-2xl font-bold text-blue-900 mt-2">
                        {{ $patient->hospital_number }}
                    </p>
                    <p class="text-xs text-blue-700 mt-2">
                        This identification number cannot be changed.
                    </p>
                </div>

                {{-- 1. Patient Biodata --}}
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
                            <input type="text" name="first_name"
                                value="{{ old('first_name', $patient->first_name) }}"
                                required class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Middle Name
                            </label>
                            <input type="text" name="middle_name"
                                value="{{ old('middle_name', $patient->middle_name) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Last Name *
                            </label>
                            <input type="text" name="last_name"
                                value="{{ old('last_name', $patient->last_name) }}"
                                required class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Date of Birth
                            </label>
                            <input type="date" name="date_of_birth"
                                max="{{ date('Y-m-d') }}"
                                value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Sex *
                            </label>
                            <select name="sex" required class="w-full rounded-lg border-gray-300">
                                <option value="">Select sex</option>
                                <option value="male" @selected(old('sex', $patient->sex) === 'male')>Male</option>
                                <option value="female" @selected(old('sex', $patient->sex) === 'female')>Female</option>
                                <option value="other" @selected(old('sex', $patient->sex) === 'other')>Other</option>
                                <option value="unknown" @selected(old('sex', $patient->sex) === 'unknown')>Unknown</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Marital Status
                            </label>
                            <select name="marital_status" class="w-full rounded-lg border-gray-300">
                                <option value="">Select status</option>
                                @foreach (['Single', 'Married', 'Divorced', 'Widowed', 'Separated'] as $status)
                                    <option value="{{ $status }}"
                                        @selected(old('marital_status', $patient->marital_status) === $status)>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Occupation
                            </label>
                            <input type="text" name="occupation"
                                value="{{ old('occupation', $patient->occupation) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Nationality *
                            </label>
                            <input type="text" name="nationality"
                                value="{{ old('nationality', $patient->nationality) }}"
                                required class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>
                </div>

                {{-- 2. Contact Information --}}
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
                            <input type="tel" name="phone"
                                value="{{ old('phone', $patient->phone) }}"
                                required class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Alternate Phone
                            </label>
                            <input type="tel" name="alternate_phone"
                                value="{{ old('alternate_phone', $patient->alternate_phone) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Email Address
                            </label>
                            <input type="email" name="email"
                                value="{{ old('email', $patient->email) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>
                </div>

                {{-- 3. Residential Address --}}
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
                            <textarea name="residential_address" rows="3"
                                class="w-full rounded-lg border-gray-300">{{ old('residential_address', $patient->residential_address) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                State
                            </label>
                            <input type="text" name="state"
                                value="{{ old('state', $patient->state) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Local Government Area
                            </label>
                            <input type="text" name="lga"
                                value="{{ old('lga', $patient->lga) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                    </div>
                </div>

                {{-- 4. Next of Kin / Emergency Contact --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">

                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-bold text-gray-800">
                            4. Next of Kin / Emergency Contact
                        </h3>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Full Name *
                            </label>
                            <input type="text"
                                name="next_of_kin[0][full_name]"
                                value="{{ old('next_of_kin.0.full_name', $kin?->full_name) }}"
                                required
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Relationship *
                            </label>
                            <input type="text"
                                name="next_of_kin[0][relationship]"
                                value="{{ old('next_of_kin.0.relationship', $kin?->relationship) }}"
                                required
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Phone Number *
                            </label>
                            <input type="tel"
                                name="next_of_kin[0][phone]"
                                value="{{ old('next_of_kin.0.phone', $kin?->phone) }}"
                                required
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Alternate Phone
                            </label>
                            <input type="tel"
                                name="next_of_kin[0][alternate_phone]"
                                value="{{ old('next_of_kin.0.alternate_phone', $kin?->alternate_phone) }}"
                                class="w-full rounded-lg border-gray-300">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Address
                            </label>
                            <textarea name="next_of_kin[0][address]" rows="3"
                                class="w-full rounded-lg border-gray-300">{{ old('next_of_kin.0.address', $kin?->address) }}</textarea>
                        </div>

                        @if ($kin?->is_primary)
                            <div class="md:col-span-2">
                                <span class="inline-block text-xs font-semibold text-green-700 bg-green-100 px-3 py-1 rounded-full">
                                    Primary Next of Kin
                                </span>
                            </div>
                        @endif

                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3 mb-6">

                    <a href="{{ route('patients.show', $patient) }}"
                       class="px-6 py-3 text-center border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                        class="px-7 py-3 bg-blue-700 text-white font-semibold rounded-lg hover:bg-blue-800">
                        Update Patient Information
                    </button>

                </div>

            </form>

        </div>
    </div>
</x-app-layout>
