
<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Open New Clinical Encounter
            </h2>

            <a href="{{ route('clinical.encounters.index') }}"
               class="text-gray-600 hover:text-gray-900 text-sm">
                Back to Encounters
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if($errors->any())
                <div class="mb-5 p-4 bg-red-100 text-red-800 rounded-lg">
                    <strong>Please correct the following errors:</strong>
                    <ul class="list-disc ml-5 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Patient Consultation Information
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Select a registered patient. A consultation draft
                        will be created automatically.
                    </p>
                </div>

                <div class="p-6 space-y-6">

                    <!-- Save Status -->
                    <div id="save-status"
                         class="hidden rounded-lg p-4 text-sm border"
                         aria-live="polite">
                        <span id="save-status-text">
                            Waiting for patient selection...
                        </span>
                    </div>

                    <!-- Patient Selection -->
                    <div>
                        <label for="patient_id"
                               class="block text-sm font-medium text-gray-700 mb-2">
                            Select Patient <span class="text-red-600">*</span>
                        </label>

                        <select id="patient_id"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">

                            <option value="">-- Select Patient --</option>

                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}"
                                {{ request('patient_id') == $patient->id ? 'selected' : '' }}>
                                    {{ $patient->hospital_number }}
                                    {{ $patient->first_name }}
                                    {{ $patient->middle_name }}
                                    {{ $patient->last_name }}
                                </option>
                            @endforeach

                        </select>

                        @if($patients->isEmpty())
                            <p class="text-sm text-red-600 mt-2">
                                No active registered patients found.
                                Please register a patient first.
                            </p>
                        @endif
                    </div>

                    <!-- Encounter Date -->
                    <div>
                        <label for="encounter_date"
                               class="block text-sm font-medium text-gray-700 mb-2">
                            Consultation Date and Time
                            <span class="text-red-600">*</span>
                        </label>

                        <input type="datetime-local"
                               id="encounter_date"
                               value="{{ old('encounter_date', now()->format('Y-m-d\TH:i')) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Encounter Type -->
                    <div>
                        <label for="encounter_type"
                               class="block text-sm font-medium text-gray-700 mb-2">
                            Encounter Type <span class="text-red-600">*</span>
                        </label>

                        <select id="encounter_type"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">

                            <option value="outpatient" selected>Outpatient</option>
                            <option value="emergency">Emergency</option>
                            <option value="inpatient">Inpatient</option>
                            <option value="follow_up">Follow-up</option>
                            <option value="other">Other</option>

                        </select>
                    </div>

                    <!-- Department -->
                    <div>
                        <label for="department_name"
                               class="block text-sm font-medium text-gray-700 mb-2">
                            Department
                        </label>

                        <input type="text"
                               id="department_name"
                               maxlength="255"
                               placeholder="e.g. General Outpatient Department"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Consultation Location -->
                    <div>
                        <label for="consultation_location"
                               class="block text-sm font-medium text-gray-700 mb-2">
                            Consultation Location
                        </label>

                        <input type="text"
                               id="consultation_location"
                               maxlength="255"
                               placeholder="e.g. Consulting Room 1"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Chief Complaint -->
                    <div>
                        <label for="chief_complaint"
                               class="block text-sm font-medium text-gray-700 mb-2">
                            General Observation / Reason for Visit
                        </label>

                        <textarea id="chief_complaint"
                                  rows="4"
                                  maxlength="5000"
                                  placeholder="Enter the patient's main complaint..."
                                  class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>

                    <!-- Attending Staff -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-sm font-medium text-blue-900">
                            Attending Healthcare Professional
                        </p>

                        <p class="text-sm text-blue-800 mt-1">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-blue-700 mt-1">
                            Your account will automatically be recorded
                            as the attending staff member.
                        </p>
                    </div>

                </div>

                <!-- Form Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t flex justify-between items-center">

                    <a href="{{ route('clinical.encounters.index') }}"
                       class="px-5 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100">
                        Cancel
                    </a>

                    <span class="text-sm text-gray-500">
                        Consultation details are saved automatically.
                    </span>

                </div>

            </div>

        </div>
    </div>

   
<script>
document.addEventListener('DOMContentLoaded', function () {

    const patientSelect = document.getElementById('patient_id');

    const fields = [
        'encounter_date',
        'encounter_type',
        'department_name',
        'consultation_location',
        'chief_complaint'
    ];

    const saveStatus = document.getElementById('save-status');
    const saveStatusText = document.getElementById('save-status-text');

    const draftUrl = @json(route('clinical.encounters.draft'));

    const autosaveUrlTemplate = @json(
        route('clinical.encounters.autosave', ['encounter' => '__ENCOUNTER_ID__'])
    );

    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    let encounterId = null;
    let autosaveTimer = null;
    let creatingDraft = false;
    let savePromise = null;
    let switchQueue = Promise.resolve();

    function showStatus(message, type = 'info') {

        saveStatus.classList.remove(
            'hidden',
            'bg-blue-50', 'border-blue-200', 'text-blue-800',
            'bg-green-50', 'border-green-200', 'text-green-800',
            'bg-red-50', 'border-red-200', 'text-red-800'
        );

        const styles = {
            success: ['bg-green-50', 'border-green-200', 'text-green-800'],
            error: ['bg-red-50', 'border-red-200', 'text-red-800'],
            info: ['bg-blue-50', 'border-blue-200', 'text-blue-800']
        };

        saveStatus.classList.add(...styles[type]);
        saveStatusText.textContent = message;
    }

    function getFieldValues() {

        const data = {};

        fields.forEach(function (field) {
            data[field] = document.getElementById(field).value;
        });

        return data;
    }

    function autosaveUrl(id) {
        return autosaveUrlTemplate.replace('__ENCOUNTER_ID__', id);
    }

    function resetFields() {

        document.getElementById('encounter_date').value =
            @json(now()->format('Y-m-d\TH:i'));

        document.getElementById('encounter_type').value = 'outpatient';

        document.getElementById('department_name').value = '';
        document.getElementById('consultation_location').value = '';
        document.getElementById('chief_complaint').value = '';
    }

    function restoreDraft(encounter) {

        fields.forEach(function (field) {

            const element = document.getElementById(field);

            element.value = encounter[field] ?? '';

        });
    }

    function updateHeading(encounterNumber) {

        const heading = document.querySelector('h3');

        if (heading) {
            heading.textContent =
                'Patient Consultation Information - ' + encounterNumber;
        }
    }

    async function saveDraft() {

        if (!encounterId) {
            return;
        }

        clearTimeout(autosaveTimer);

        const currentEncounterId = encounterId;
        const data = getFieldValues();

        // Wait for any previous save to finish.
        if (savePromise) {
            await savePromise;
        }

        // Do not save to an encounter that has since been switched.
        if (encounterId !== currentEncounterId) {
            return;
        }

        showStatus('Saving consultation...');

        savePromise = (async function () {

            const response = await fetch(autosaveUrl(currentEncounterId), {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Unable to save consultation.'
                );
            }

            if (encounterId === currentEncounterId) {
                showStatus(
                    'All changes saved successfully at ' + result.saved_at,
                    'success'
                );
            }

        })();

        try {
            await savePromise;
        } catch (error) {
            if (encounterId === currentEncounterId) {
                showStatus(error.message, 'error');
            }
            throw error;
        } finally {
            savePromise = null;
        }
    }

    async function waitForSave() {
        if (savePromise) {
            await savePromise;
        }
    }

    async function createDraft(patientId) {

        if (creatingDraft) {
            return;
        }

        creatingDraft = true;

        showStatus('Checking for an existing consultation draft...');

        try {

            const response = await fetch(draftUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    patient_id: patientId,
                    encounter_date:
                        document.getElementById('encounter_date').value,
                    encounter_type:
                        document.getElementById('encounter_type').value
                })
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Unable to open consultation draft.'
                );
            }

            encounterId = result.encounter_id;

            if (result.existing_draft) {

                restoreDraft(result.encounter);

                showStatus(
                    'Existing draft recovered: ' + result.encounter_number,
                    'success'
                );

            } else {

                showStatus(
                    'New consultation draft created: ' + result.encounter_number,
                    'success'
                );

            }

            updateHeading(result.encounter_number);

        } catch (error) {

            encounterId = null;
            showStatus(error.message, 'error');

        } finally {
            creatingDraft = false;
        }
    }

    async function switchPatient(patientId) {

        if (!patientId) {
            return;
        }

        clearTimeout(autosaveTimer);

        // Finish saving the previous patient's consultation.
        if (encounterId) {
            try {
                await saveDraft();
                await waitForSave();
            } catch (error) {
                // Stop switching if the previous patient's data failed to save.
                showStatus(
                    'Previous consultation was not saved. Please retry before switching.',
                    'error'
                );
                return;
            }
        }

        // Detach the previous encounter.
        encounterId = null;

        // Clear previous patient's information from the screen.
        resetFields();

        const heading = document.querySelector('h3');

        if (heading) {
            heading.textContent = 'Patient Consultation Information';
        }

        // Create or recover the selected patient's own draft.
        await createDraft(patientId);
    }

    function scheduleAutosave() {

        if (!encounterId) {
            return;
        }

        clearTimeout(autosaveTimer);

        showStatus('Changes detected. Waiting to save...');

        autosaveTimer = setTimeout(function () {
            saveDraft();
        }, 1000);
    }

    // Patient switching remains enabled.
    patientSelect.addEventListener('change', function () {

        const selectedPatient = patientSelect.value;

        if (!selectedPatient) {
            return;
        }

        // Queue switches to prevent overlapping requests.
        switchQueue = switchQueue.then(function () {
            return switchPatient(selectedPatient);
        }).catch(function (error) {
            showStatus(error.message, 'error');
        });

    });

    // Monitor consultation fields for changes.
    fields.forEach(function (field) {

        const element = document.getElementById(field);

        element.addEventListener('input', scheduleAutosave);
        element.addEventListener('change', scheduleAutosave);

    });

    // Recover a patient automatically when opened from Resume Draft.
    if (patientSelect.value) {

        switchQueue = switchQueue.then(function () {
            return switchPatient(patientSelect.value);
        });

    }

});
</script>


</x-app-layout>

