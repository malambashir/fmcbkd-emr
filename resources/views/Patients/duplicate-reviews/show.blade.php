
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">
                Review Duplicate Registration
            </h2>

            <a href="{{ route('patients.duplicate-reviews.index') }}"
               class="text-sm text-blue-600 hover:underline">
                Back to Review List
            </a>
        </div>
    </x-slot>

    @php
        $data = $review->patient_data ?? [];
        $kin = $data['next_of_kin'][0] ?? [];
        $matched = $review->matchedPatient;
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6 rounded-lg bg-white p-5 shadow">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            DUP-{{ str_pad($review->id, 6, '0', STR_PAD_LEFT) }}
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Submitted by:
                            {{ $review->requestedBy?->name ?? 'Unknown' }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Submitted:
                            {{ $review->created_at?->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <span class="rounded-full px-4 py-2 text-sm font-semibold
                        {{ $review->status === 'pending'
                            ? 'bg-amber-100 text-amber-800'
                            : ($review->status === 'approved'
                                ? 'bg-green-100 text-green-800'
                                : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($review->status) }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                
{{-- Possible Existing Patient Candidates --}}
<div class="rounded-lg bg-white shadow">

    <div class="border-b bg-blue-50 p-5">
        <h3 class="font-bold text-blue-800">
            Possible Existing Patient Records
        </h3>

        <p class="mt-1 text-sm text-gray-600">
            Compare the records below with the proposed registration.
            Select the correct existing patient if the person is already registered.
        </p>
    </div>

    <div class="space-y-4 p-5">

        @forelse($matchedPatients as $candidate)

            <div class="rounded-lg border p-4">

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h4 class="font-bold text-gray-800">
                        Candidate {{ $loop->iteration }}
                    </h4>

                    @if($candidate->trashed())
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                            Soft-deleted record
                        </span>
                    @else
                        <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">
                            Possible match
                        </span>
                    @endif
                </div>

                <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">

                    <div>
                        <p class="text-xs text-gray-500">Hospital Number</p>
                        <p class="font-semibold">
                            {{ $candidate->hospital_number }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Full Name</p>
                        <p class="font-semibold">
                            {{ $candidate->first_name }}
                            {{ $candidate->middle_name }}
                            {{ $candidate->last_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Date of Birth</p>
                        <p>
                            {{ $candidate->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Sex</p>
                        <p>{{ ucfirst($candidate->sex ?? 'Unknown') }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Phone</p>
                        <p>{{ $candidate->phone ?? 'Not provided' }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500">Address</p>
                        <p>
                            {{ $candidate->residential_address ?? 'Not provided' }}
                        </p>
                    </div>

                </div>

                @if(!$candidate->trashed()
                    && $review->status === 'pending'
                    && auth()->id() !== $review->requested_by)

                    <form method="POST"
                          action="{{ route(
                              'patients.duplicate-reviews.select-existing',
                              [$review, $candidate]
                          ) }}"
                          class="mt-4">

                        @csrf

                        <button type="submit"
                                onclick="return confirm('Confirm that this is the same patient? The existing hospital record will be retained. No new patient record or hospital number will be created.')"
                                class="rounded-md bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">

                            Select This Patient

                        </button>

                    </form>

                @endif

            </div>

        @empty

            <p class="text-sm text-gray-500">
                No matching patient records were found for this review.
            </p>

        @endforelse

    </div>
</div>

                {{-- Proposed patient --}}
                <div class="rounded-lg bg-white shadow">
                    <div class="border-b bg-amber-50 p-5">
                        <h3 class="font-bold text-amber-800">
                            Proposed New Patient
                        </h3>
                    </div>

                    <div class="space-y-3 p-5">

                        <div>
                            <p class="text-xs text-gray-500">Full Name</p>
                            <p class="font-semibold">
                                {{ $data['first_name'] ?? '' }}
                                {{ $data['middle_name'] ?? '' }}
                                {{ $data['last_name'] ?? '' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Date of Birth</p>
                            <p>{{ $data['date_of_birth'] ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Sex</p>
                            <p>{{ ucfirst($data['sex'] ?? 'Unknown') }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Phone</p>
                            <p>{{ $data['phone'] ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p>{{ $data['email'] ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Address</p>
                            <p>{{ $data['residential_address'] ?? 'Not provided' }}</p>
                        </div>

                        <div class="border-t pt-4">
                            <h4 class="font-semibold text-gray-700">
                                Next of Kin
                            </h4>

                            <p>{{ $kin['full_name'] ?? 'Not provided' }}</p>
                            <p>{{ $kin['relationship'] ?? '' }}</p>
                            <p>{{ $kin['phone'] ?? '' }}</p>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Officer's explanation --}}
            <div class="mt-6 rounded-lg bg-white p-5 shadow">
                <h3 class="font-bold text-gray-800">
                    Medical Records Officer's Explanation
                </h3>

                <p class="mt-3 whitespace-pre-line text-gray-700">
                    {{ $review->review_reason ?? 'No explanation provided.' }}
                </p>
            </div>

            {{-- Supervisor decision --}}
            @if($review->status === 'pending')

                @if(auth()->id() !== $review->requested_by)

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="rounded-lg border border-green-200 bg-white p-5 shadow">
                            <h3 class="font-bold text-green-800">
                                Approve Registration
                            </h3>

                            <p class="mt-2 text-sm text-gray-600">
                                Approval creates a new patient record and
                                assigns a new hospital number.
                            </p>

                            <form method="POST"
                                  action="{{ route('patients.duplicate-reviews.approve', $review) }}"
                                  class="mt-4">

                                @csrf
                                @method('PATCH')

                                <label class="block text-sm font-medium text-gray-700">
                                    Approval reason
                                </label>

                                <textarea
                                    name="review_reason"
                                    required
                                    minlength="10"
                                    maxlength="2000"
                                    rows="4"
                                    class="mt-2 w-full rounded-md border-gray-300"
                                    placeholder="Explain why this registration is approved..."
                                >{{ old('review_reason') }}</textarea>

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to approve this registration and create a new patient record?')"
                                        class="mt-3 rounded-md bg-green-600 px-5 py-2 text-white hover:bg-green-700">
                                    Approve Registration
                                </button>

                            </form>
                        </div>

                        <div class="rounded-lg border border-red-200 bg-white p-5 shadow">
                            <h3 class="font-bold text-red-800">
                                Reject Registration
                            </h3>

                            <p class="mt-2 text-sm text-gray-600">
                                Reject the request if the proposed patient
                                is confirmed to be an existing patient.
                            </p>

                            <form method="POST"
                                  action="{{ route('patients.duplicate-reviews.reject', $review) }}"
                                  class="mt-4">

                                @csrf
                                @method('PATCH')

                                <label class="block text-sm font-medium text-gray-700">
                                    Rejection reason
                                </label>

                                <textarea
                                    name="review_reason"
                                    required
                                    minlength="10"
                                    maxlength="2000"
                                    rows="4"
                                    class="mt-2 w-full rounded-md border-gray-300"
                                    placeholder="Explain why this registration is rejected..."
                                >{{ old('review_reason') }}</textarea>

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to reject this registration request?')"
                                        class="mt-3 rounded-md bg-red-600 px-5 py-2 text-white hover:bg-red-700">
                                    Reject Registration
                                </button>

                            </form>
                        </div>

                    </div>

                @else

                    <div class="mt-6 rounded-lg bg-amber-50 p-4 text-amber-800">
                        You submitted this request. Another authorised supervisor
                        must review it.
                    </div>

                @endif

            @else

                <div class="mt-6 rounded-lg bg-gray-100 p-5">
                    <h3 class="font-semibold text-gray-800">
                        Review Decision
                    </h3>

                    <p class="mt-2 text-sm text-gray-700">
                        Status: {{ ucfirst($review->status) }}
                    </p>

                    <p class="mt-2 text-sm text-gray-700">
                        Reviewed by:
                        {{ $review->reviewedBy?->name ?? 'Unknown' }}
                    </p>

                    <p class="mt-2 text-sm text-gray-700">
                        Decision reason:
                        {{ $review->review_reason }}
                    </p>

                    @if($review->createdPatient)
                        <p class="mt-2 text-sm font-semibold text-green-700">
                            Created Hospital Number:
                            {{ $review->createdPatient->hospital_number }}
                        </p>
                    @endif
                </div>

            @endif

            {{-- Audit history --}}
            <div class="mt-6 rounded-lg bg-white p-5 shadow">
                <h3 class="font-bold text-gray-800">
                    Audit History
                </h3>

                @forelse($review->audits as $audit)

                    <div class="mt-4 border-b pb-3 last:border-0">
                        <p class="font-semibold text-gray-700">
                            {{ ucfirst($audit->action) }}
                        </p>

                        <p class="text-sm text-gray-600">
                            By: {{ $audit->performedBy?->name ?? 'Unknown' }}
                        </p>

                        <p class="text-sm text-gray-600">
                            Date: {{ $audit->performed_at?->format('d M Y, h:i A') }}
                        </p>

                        <p class="text-sm text-gray-600">
                            Reason: {{ $audit->reason ?? 'Not provided' }}
                        </p>
                    </div>

                @empty

                    <p class="mt-3 text-sm text-gray-500">
                        No audit records found.
                    </p>

                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
