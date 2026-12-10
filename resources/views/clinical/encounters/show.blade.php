
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-3">
            <div>
                <h2 class="font-semibold text-xl text-gray-800">
                    Clinical Encounter Details
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $encounter->encounter_number }}
                </p>
            </div>

            <a href="{{ route('clinical.encounters.index') }}"
               class="text-gray-600 hover:text-gray-900 text-sm">
                Back to Encounters
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-5 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-4 bg-red-100 text-red-800 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Patient Information -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">

                <div class="flex justify-between items-start flex-wrap gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            Patient Information
                        </h3>

                        <p class="text-xl font-semibold text-blue-700 mt-3">
                            {{ $encounter->patient->first_name }}
                            {{ $encounter->patient->middle_name }}
                            {{ $encounter->patient->last_name }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            Hospital Number:
                            {{ $encounter->patient->hospital_number }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Sex: {{ ucfirst($encounter->patient->sex) }}
                            |
                            Age: {{ $encounter->patient->age ?? 'Not recorded' }}
                        </p>
                    </div>

                    <div>
                        <span class="px-3 py-2 rounded-full text-sm font-semibold
                            {{ $encounter->status === 'completed'
                                ? 'bg-green-100 text-green-800'
                                : ($encounter->status === 'cancelled'
                                    ? 'bg-red-100 text-red-800'
                                    : 'bg-blue-100 text-blue-800') }}">
                            {{ ucwords(str_replace('_', ' ', $encounter->status)) }}
                        </span>
                    </div>
                </div>

            </div>

            <!-- Encounter Information -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">

                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    Consultation Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div>
                        <p class="text-sm text-gray-500">Encounter Number</p>
                        <p class="font-semibold text-gray-800">
                            {{ $encounter->encounter_number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Date and Time</p>
                        <p class="font-semibold text-gray-800">
                            {{ $encounter->encounter_date?->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Encounter Type</p>
                        <p class="font-semibold text-gray-800">
                            {{ ucwords(str_replace('_', ' ', $encounter->encounter_type)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Department</p>
                        <p class="font-semibold text-gray-800">
                            {{ $encounter->department_name ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Consultation Location</p>
                        <p class="font-semibold text-gray-800">
                            {{ $encounter->consultation_location ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Attending Professional</p>
                        <p class="font-semibold text-gray-800">
                            {{ $encounter->attendingUser->name ?? 'N/A' }}
                        </p>
                    </div>

                </div>

                <div class="mt-6 border-t pt-5">
                    <p class="text-sm text-gray-500 mb-2">
                        Chief Complaint
                    </p>

                    <p class="text-gray-800 whitespace-pre-line">
                        {{ $encounter->chief_complaint ?? 'No chief complaint recorded.' }}
                    </p>
                </div>

            </div>
@php
    $canEditAssessment =
        auth()->user()->hasPermission('consultations.update')
        && (int) $encounter->attending_user_id === (int) auth()->id()
        && in_array($encounter->status, ['open', 'in_progress']);
@endphp

<!-- Clinical Assessment Workspace -->
<div class="bg-white shadow-sm rounded-lg p-6 mb-6">

    <div class="flex justify-between items-center flex-wrap gap-3 mb-5">
        <div>
            <h3 class="text-lg font-bold text-gray-800">
                Clinical Assessment
            </h3>

            <p class="text-sm text-gray-500 mt-1">
                Document the patient's history, examination and clinical assessment.
            </p>
        </div>

        @if($canEditAssessment)
            <span id="assessment-save-status"
                  class="text-sm text-gray-500">
                Ready to document
            </span>
        @endif
    </div>

    @if($canEditAssessment)

        <form id="clinical-assessment-form"
              data-url="{{ route('clinical.encounters.assessment-autosave', $encounter) }}">

            @csrf

            <div class="space-y-5">

                <div>
                    <label for="history_of_present_illness"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        1. History of Present Illness (HPI)
                    </label>

                    <textarea
                        id="history_of_present_illness"
                        name="history_of_present_illness"
                        rows="4"
                        maxlength="10000"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Document the patient's presenting symptoms, onset, duration, progression and relevant details..."
                    >{{ old('history_of_present_illness', $encounter->history_of_present_illness) }}</textarea>
                </div>

                <div>
                    <label for="relevant_medical_history"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        2. Relevant Medical History
                    </label>

                    <textarea
                        id="relevant_medical_history"
                        name="relevant_medical_history"
                        rows="4"
                        maxlength="10000"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Document relevant past medical history, surgical history, allergies, medications and family history..."
                    >{{ old('relevant_medical_history', $encounter->relevant_medical_history) }}</textarea>
                </div>

                <div>
                    <label for="clinical_examination"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        3. Clinical Examination
                    </label>

                    <textarea
                        id="clinical_examination"
                        name="clinical_examination"
                        rows="4"
                        maxlength="10000"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Document relevant physical examination findings..."
                    >{{ old('clinical_examination', $encounter->clinical_examination) }}</textarea>
                </div>

                <div>
                    <label for="assessment"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        4. Clinical Assessment
                    </label>

                    <textarea
                        id="assessment"
                        name="assessment"
                        rows="4"
                        maxlength="10000"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Document the clinician's overall assessment and clinical impression..."
                    >{{ old('assessment', $encounter->assessment) }}</textarea>
                </div>

            </div>

        </form>

    @else

        <div class="space-y-5">

            <div>
                <h4 class="text-sm font-semibold text-gray-700 mb-2">
                    1. History of Present Illness
                </h4>

                <p class="text-gray-700 whitespace-pre-line">
                    {{ $encounter->history_of_present_illness ?: 'Not recorded.' }}
                </p>
            </div>

            <div class="border-t pt-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-2">
                    2. Relevant Medical History
                </h4>

                <p class="text-gray-700 whitespace-pre-line">
                    {{ $encounter->relevant_medical_history ?: 'Not recorded.' }}
                </p>
            </div>

            <div class="border-t pt-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-2">
                    3. Clinical Examination
                </h4>

                <p class="text-gray-700 whitespace-pre-line">
                    {{ $encounter->clinical_examination ?: 'Not recorded.' }}
                </p>
            </div>

            <div class="border-t pt-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-2">
                    4. Clinical Assessment
                </h4>

                <p class="text-gray-700 whitespace-pre-line">
                    {{ $encounter->assessment ?: 'Not recorded.' }}
                </p>
            </div>

        </div>

    @endif

</div>
            <!-- Clinical Records -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Vital Signs -->
                @if(auth()->user()->hasPermission('clinical.vitals.view'))
                    <div class="bg-white shadow-sm rounded-lg p-6">

                        <div class="flex justify-between items-center flex-wrap gap-3 mb-4">
                            <h3 class="text-lg font-bold text-gray-800">
                                Vital Signs
                            </h3>

                            @if(
                                auth()->user()->hasPermission('clinical.vitals.record')
                                && in_array($encounter->status, ['open', 'in_progress'])
                            )
                                <a href="{{ route('clinical.vitals.create', $encounter) }}"
                                    class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                         + Record Vital Signs
                                </a>
                            @endif
                        </div>

                        @forelse($encounter->vitalSigns as $vital)

                            <div class="border-b py-3 last:border-0">

                                <p class="text-xs text-gray-500">
                                    {{ $vital->recorded_at?->format('d M Y, h:i A') }}
                                </p>

                                <div class="grid grid-cols-2 gap-3 mt-3 text-sm">

                                    <p>
                                        Blood Pressure:
                                        <strong>
                                            {{ $vital->blood_pressure_systolic ?? '--' }}/{{ $vital->blood_pressure_diastolic ?? '--' }}
                                        </strong>
                                    </p>

                                    <p>
                                        Temperature:
                                        <strong>
                                            {{ $vital->temperature ?? '--' }} °C
                                        </strong>
                                    </p>

                                    <p>
                                        Pulse:
                                        <strong>
                                            {{ $vital->pulse_rate ?? '--' }} bpm
                                        </strong>
                                    </p>

                                    <p>
                                        Respiratory Rate:
                                        <strong>
                                            {{ $vital->respiratory_rate ?? '--' }}
                                        </strong>
                                    </p>

                                    <p>
                                        Oxygen Saturation:
                                        <strong>
                                            {{ $vital->oxygen_saturation ?? '--' }}%
                                        </strong>
                                    </p>

                                    <p>
                                        Weight:
                                        <strong>
                                            {{ $vital->weight ?? '--' }} kg
                                        </strong>
                                    </p>

                                    <p>
                                        Height:
                                        <strong>
                                            {{ $vital->height ?? '--' }} cm
                                        </strong>
                                    </p>

                                    <p>
                                        BMI:
                                        <strong>
                                            {{ $vital->bmi ?? '--' }}
                                        </strong>
                                    </p>

                                </div>

                                @if($vital->additional_observations)
                                    <p class="text-sm text-gray-700 mt-3 whitespace-pre-line">
                                        <strong>Observations:</strong>
                                        {{ $vital->additional_observations }}
                                    </p>
                                @endif

                                <p class="text-xs text-gray-500 mt-3">
                                    Recorded by:
                                    {{ $vital->recordedBy->name ?? 'N/A' }}
                                </p>

                            </div>

                        @empty
                            <p class="text-sm text-gray-500">
                                No vital signs recorded yet.
                            </p>
                        @endforelse

                    </div>
                @endif

                <!-- Diagnoses -->
                @if(auth()->user()->hasPermission('clinical.diagnoses.view'))
                    <div class="bg-white shadow-sm rounded-lg p-6">

                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            Clinical Diagnoses
                        </h3>

                        @forelse($encounter->diagnoses as $diagnosis)

                            <div class="border-b py-3 last:border-0">

                                <p class="font-semibold text-gray-800">
                                    {{ $diagnosis->diagnosis_name }}
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    Code: {{ $diagnosis->diagnosis_code ?? 'Not specified' }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Type:
                                    {{ ucfirst($diagnosis->diagnosis_type) }}
                                    |
                                    Status:
                                    {{ ucfirst(str_replace('_', ' ', $diagnosis->status)) }}
                                </p>

                                <p class="text-xs text-gray-500 mt-2">
                                    Diagnosed by:
                                    {{ $diagnosis->diagnosedBy->name ?? 'N/A' }}
                                </p>

                            </div>

                        @empty
                            <p class="text-sm text-gray-500">
                                No diagnoses recorded yet.
                            </p>
                        @endforelse

                    </div>
                @endif

                <!-- Treatment Plans -->
                @if(auth()->user()->hasPermission('clinical.treatment.view'))
                    <div class="bg-white shadow-sm rounded-lg p-6">

                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            Treatment and Management Plans
                        </h3>

                        @forelse($encounter->treatmentPlans as $treatment)

                            <div class="border-b py-3 last:border-0">

                                <p class="font-semibold text-gray-800">
                                    {{ $treatment->title }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Type: {{ ucfirst($treatment->treatment_type) }}
                                    |
                                    Status: {{ ucfirst(str_replace('_', ' ', $treatment->status)) }}
                                </p>

                                <p class="text-sm text-gray-700 mt-2 whitespace-pre-line">
                                    {{ $treatment->description }}
                                </p>

                                @if($treatment->medication_details)
                                    <p class="text-sm text-gray-700 mt-2 whitespace-pre-line">
                                        <strong>Medication:</strong>
                                        {{ $treatment->medication_details }}
                                    </p>
                                @endif

                                @if($treatment->procedure_details)
                                    <p class="text-sm text-gray-700 mt-2 whitespace-pre-line">
                                        <strong>Procedures:</strong>
                                        {{ $treatment->procedure_details }}
                                    </p>
                                @endif

                                @if($treatment->patient_instructions)
                                    <p class="text-sm text-gray-700 mt-2 whitespace-pre-line">
                                        <strong>Instructions:</strong>
                                        {{ $treatment->patient_instructions }}
                                    </p>
                                @endif

                                <p class="text-xs text-gray-500 mt-2">
                                    Prescribed by:
                                    {{ $treatment->prescribedBy->name ?? 'N/A' }}
                                </p>

                            </div>

                        @empty
                            <p class="text-sm text-gray-500">
                                No treatment plans recorded yet.
                            </p>
                        @endforelse

                    </div>
                @endif

                <!-- Clinical Notes -->
                @if(auth()->user()->hasPermission('clinical.notes.view'))
                    <div class="bg-white shadow-sm rounded-lg p-6">

                        <h3 class="text-lg font-bold text-gray-800 mb-4">
                            Clinical Notes
                        </h3>

                        @forelse($encounter->notes as $note)

                            <div class="border-b py-3 last:border-0">

                                <p class="font-semibold text-gray-800">
                                    {{ $note->title ?? ucfirst($note->note_type) . ' Note' }}
                                </p>

                                @if($note->is_confidential)
                                    <span class="inline-block mt-1 px-2 py-1 bg-red-100 text-red-800 text-xs rounded">
                                        Confidential
                                    </span>
                                @endif

                                <p class="text-xs text-gray-500 mt-2">
                                    {{ $note->recorded_at?->format('d M Y, h:i A') }}
                                </p>

                                <p class="text-sm text-gray-700 mt-3 whitespace-pre-line">
                                    {{ $note->note_content }}
                                </p>

                                <p class="text-xs text-gray-500 mt-2">
                                    Written by:
                                    {{ $note->author->name ?? 'N/A' }}
                                </p>

                            </div>

                        @empty
                            <p class="text-sm text-gray-500">
                                No clinical notes available to your account.
                            </p>
                        @endforelse

                    </div>
                @endif

            </div>

            <!-- Encounter Completion -->
            @if(in_array($encounter->status, ['open', 'in_progress'])
                && auth()->user()->hasPermission('clinical.encounters.complete'))

                <div class="mt-6 bg-white shadow-sm rounded-lg p-6">

                    <h3 class="text-lg font-bold text-gray-800">
                        Complete Consultation
                    </h3>

                    <p class="text-sm text-gray-500 mt-2 mb-4">
                        Complete this encounter when the consultation and required documentation are finished.
                    </p>

                    <form method="POST"
                          action="{{ route('clinical.encounters.complete', $encounter) }}"
                          onsubmit="return confirm('Are you sure you want to complete this clinical encounter?');">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
                            Complete Encounter
                        </button>

                    </form>

                </div>

            @endif

        </div>
    </div>
    @if($canEditAssessment)
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('clinical-assessment-form');
    const status = document.getElementById('assessment-save-status');

    if (!form || !status) {
        return;
    }

    const fields = form.querySelectorAll('textarea');
    const token = form.querySelector('input[name="_token"]').value;

    let saveTimer = null;
    let saving = false;
    let pendingSave = false;

    async function saveAssessment() {

        if (saving) {
            pendingSave = true;
            return;
        }

        saving = true;
        pendingSave = false;

        status.textContent = 'Saving...';
        status.className = 'text-sm text-blue-600';

        const formData = new FormData(form);

        const data = {};

        fields.forEach(function (field) {
            data[field.name] = field.value;
        });

        try {

            const response = await fetch(form.dataset.url, {
                method: 'PATCH',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Unable to save clinical assessment.'
                );
            }

            status.textContent = 'Saved at ' + result.saved_at;
            status.className = 'text-sm text-green-600';

        } catch (error) {

            status.textContent = 'Save failed. Please try again.';
            status.className = 'text-sm text-red-600';

            console.error('Clinical assessment autosave:', error);

        } finally {

            saving = false;

            if (pendingSave) {
                pendingSave = false;
                saveAssessment();
            }
        }
    }

    fields.forEach(function (field) {

        field.addEventListener('input', function () {

            clearTimeout(saveTimer);

            status.textContent = 'Unsaved changes...';
            status.className = 'text-sm text-orange-600';

            saveTimer = setTimeout(saveAssessment, 1000);
        });

        field.addEventListener('blur', function () {

            clearTimeout(saveTimer);
            saveAssessment();

        });

    });

    window.addEventListener('beforeunload', function (event) {

        if (saveTimer !== null) {
            event.preventDefault();
            event.returnValue = '';
        }

    });

});
</script>
@endif
</x-app-layout>
