
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Duplicate Patient Registration Reviews
            </h2>

            <a href="{{ route('patients.index') }}"
               class="text-sm text-blue-600 hover:underline">
                Back to Patient Directory
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-6 grid grid-cols-1 sm:grid-cols-3 gap-4">

                <div class="rounded-lg bg-white shadow p-5">
                    <p class="text-sm text-gray-500">Total Requests</p>
                    <p class="mt-2 text-2xl font-bold text-gray-800">
                        {{ $reviews->total() }}
                    </p>
                </div>

                <div class="rounded-lg bg-white shadow p-5">
                    <p class="text-sm text-gray-500">Pending on This Page</p>
                    <p class="mt-2 text-2xl font-bold text-amber-600">
                        {{ $reviews->where('status', 'pending')->count() }}
                    </p>
                </div>

                <div class="rounded-lg bg-white shadow p-5">
                    <p class="text-sm text-gray-500">Current Page</p>
                    <p class="mt-2 text-2xl font-bold text-gray-800">
                        {{ $reviews->currentPage() }}
                    </p>
                </div>

            </div>

            <div class="overflow-hidden rounded-lg bg-white shadow">

                <div class="border-b p-5">
                    <h3 class="font-semibold text-gray-800">
                        Duplicate Registration Requests
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Review suspected duplicate patient registrations
                        submitted by Medical Records Officers.
                    </p>
                </div>

                @if($reviews->isEmpty())

                    <div class="p-8 text-center text-gray-500">
                        No duplicate registration requests found.
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Reference
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Existing Patient
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Submitted By
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Date Submitted
                                    </th>

                                    <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                                        Status
                                    </th>

                                    <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-gray-500">
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">

                                @foreach($reviews as $review)

                                    <tr class="hover:bg-gray-50">

                                        <td class="px-5 py-4 text-sm font-medium text-gray-800">
                                            DUP-{{ str_pad($review->id, 6, '0', STR_PAD_LEFT) }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700">
                                            @if($review->matchedPatient)
                                                {{ $review->matchedPatient->first_name }}
                                                {{ $review->matchedPatient->last_name }}

                                                <div class="text-xs text-gray-500">
                                                    {{ $review->matchedPatient->hospital_number }}
                                                </div>
                                            @else
                                                Patient record unavailable
                                            @endif
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700">
                                            {{ $review->requestedBy?->name ?? 'Unknown' }}
                                        </td>

                                        <td class="px-5 py-4 text-sm text-gray-700">
                                            {{ $review->created_at?->format('d M Y, h:i A') }}
                                        </td>

                                        <td class="px-5 py-4 text-sm">
                                            @if($review->status === 'pending')
                                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                                    Pending
                                                </span>
                                            @elseif($review->status === 'approved')
                                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                    Approved
                                                </span>
                                            @else
                                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                    Rejected
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-5 py-4 text-right text-sm">
                                            <a href="{{ route('patients.duplicate-reviews.show', $review) }}"
                                               class="font-medium text-blue-600 hover:underline">
                                                Review Details
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    <div class="border-t p-4">
                        {{ $reviews->links() }}
                    </div>

                @endif

            </div>

        </div>
    </div>
</x-app-layout>
