
<x-app-layout>

    {{-- PAGE HEADER --}}
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div>
                <h2 class="font-semibold text-xl text-gray-800">
                    Staff Management
                </h2>

                <p class="text-sm text-gray-500">
                    Federal Medical Centre Birnin Kudu
                </p>
            </div>

            @if(auth()->user()->hasPermission('users.create'))
                <a href="{{ route('admin.staff.create') }}"
                   class="bg-blue-900 hover:bg-blue-800 text-white px-5 py-2 rounded-md text-sm font-semibold">
                    + Register New Staff
                </a>
            @endif

        </div>
    </x-slot>

    {{-- PAGE CONTENT --}}
    <div class="py-8">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                {{-- HOSPITAL BRANDING --}}
                <div class="flex items-center gap-4 border-b pb-5 mb-6">

                    <img src="{{ asset('images/fmc-bkd-logo.png') }}"
                         alt="FMC BKD Logo"
                         class="h-16 w-16 object-contain">

                    <div>
                        <h3 class="text-lg font-bold text-blue-900">
                            FMC BKD STAFF DIRECTORY
                        </h3>

                        <p class="text-sm text-gray-500">
                            Electronic Medical Records Management System
                        </p>
                    </div>

                </div>

                {{-- SUCCESS MESSAGE --}}
                @if(session('success'))
                    <div class="mb-5 rounded-md bg-green-50 border border-green-200 p-4 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- WARNING MESSAGE --}}
@if(session('warning'))
    <div class="mb-5 rounded-md bg-yellow-50 border border-yellow-200 p-4 text-yellow-700">
        {{ session('warning') }}
    </div>
@endif

{{-- VALIDATION ERRORS --}}
@if($errors->any())
    <div class="mb-5 rounded-md bg-red-50 border border-red-200 p-4 text-red-700">

        <p class="font-semibold mb-2">
            Please correct the following:
        </p>

        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif

{{-- ERROR MESSAGE --}}
@if(session('error'))
    <div class="mb-5 rounded-md bg-red-50 border border-red-200 p-4 text-red-700">
        {{ session('error') }}
    </div>
@endif
                {{-- STAFF SUMMARY --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

                    <div class="rounded-lg border bg-gray-50 p-4">
                        <p class="text-sm text-gray-500">
                            Total Registered Staff
                        </p>

                        <p class="text-2xl font-bold text-blue-900">
                            {{ $staff->total() }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4">
                        <p class="text-sm text-yellow-700">
                            Pending Approval
                        </p>

                        <p class="text-2xl font-bold text-yellow-800">
                            {{ $pendingCount }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-green-200 bg-green-50 p-4">
                        <p class="text-sm text-green-700">
                            Active Accounts
                        </p>

                        <p class="text-2xl font-bold text-green-800">
                            {{ \App\Models\User::where('is_active', true)->count() }}
                        </p>
                    </div>

                </div>

                {{-- STAFF TABLE --}}
                <div class="overflow-x-auto">

                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-blue-900 text-white">

                            <tr>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase whitespace-nowrap">
                                    S/N
                                </th>

                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase whitespace-nowrap">
                                    Actions
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase whitespace-nowrap">
                                    Staff Name
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase whitespace-nowrap">
                                    Email Address
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase whitespace-nowrap">
                                    Staff Category
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase whitespace-nowrap">
                                    Staff Number
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase whitespace-nowrap">
                                    Department
                                </th>

                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase whitespace-nowrap">
                                    Role
                                </th>

                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase whitespace-nowrap">
                                    Approval
                                </th>

                                <th class="px-4 py-3 text-center text-xs font-semibold uppercase whitespace-nowrap">
                                    Account
                                </th>

                            </tr>

                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @forelse($staff as $index => $member)

                                <tr class="hover:bg-gray-50 align-top">

                                    {{-- S/N --}}
                                    <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">
                                        {{ $staff->firstItem() + $index }}
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td class="px-4 py-3 text-center">

                                        <div class="flex flex-col items-center gap-2 min-w-[125px]">

                                            {{-- EDIT --}}
                                            @if(
                                                auth()->user()->hasRole('super-administrator') &&
                                                auth()->user()->hasPermission('users.update') &&
                                                !$member->hasRole('super-administrator')
                                            )

                                                <a href="{{ route('admin.staff.edit', $member->id) }}"
                                                   class="block w-full rounded-lg bg-blue-900 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-800">
                                                    EDIT
                                                </a>

                                            @endif

                                            {{-- APPROVAL CONTROLS --}}
                                            @if(
                                                auth()->user()->hasRole('super-administrator') &&
                                                auth()->user()->hasPermission('users.update') &&
                                                !$member->hasRole('super-administrator') &&
                                                $member->approval_status === 'pending'
                                            )

                                                {{-- APPROVE --}}
                                                <form method="POST"
                                                      action="{{ route('admin.staff.approve', $member->id) }}"
                                                      class="w-full"
                                                      onsubmit="return confirm('Are you sure you want to approve this staff account?');">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="block w-full rounded-lg bg-green-600 px-3 py-2 text-xs font-semibold text-white hover:bg-green-700">
                                                        APPROVE
                                                    </button>

                                                </form>

                                                {{-- REJECT --}}
                                                <details class="w-full text-left">

                                                    <summary class="cursor-pointer rounded-lg bg-red-600 px-3 py-2 text-center text-xs font-semibold text-white hover:bg-red-700">
                                                        REJECT
                                                    </summary>

                                                    <form method="POST"
                                                          action="{{ route('admin.staff.reject', $member->id) }}"
                                                          class="mt-2 rounded-lg border border-red-200 bg-red-50 p-3">

                                                        @csrf
                                                        @method('PATCH')

                                                        <label class="block text-xs font-semibold text-gray-700 mb-2">
                                                            Reason for rejection
                                                        </label>

                                                        <textarea name="rejection_reason"
                                                                  rows="3"
                                                                  required
                                                                  maxlength="2000"
                                                                  class="w-full rounded-md border-gray-300 text-xs"
                                                                  placeholder="Enter the reason for rejecting this account"></textarea>

                                                        <button type="submit"
                                                                onclick="return confirm('Are you sure you want to reject this account?');"
                                                                class="mt-2 w-full rounded-md bg-red-700 px-3 py-2 text-xs font-semibold text-white hover:bg-red-800">
                                                            CONFIRM REJECTION
                                                        </button>

                                                    </form>

                                                </details>

                                            @endif

                                            {{-- RESEND INVITATION --}}
                                            @if(
                                                auth()->user()->hasRole('super-administrator') &&
                                                auth()->user()->hasPermission('users.update') &&
                                                !$member->hasRole('super-administrator') &&
                                                $member->approval_status === 'approved' &&
                                                !$member->is_active
                                            )

                                                <form method="POST"
                                                      action="{{ route('admin.staff.resend-invitation', $member->id) }}"
                                                      class="w-full">

                                                    @csrf

                                                    
                                                <button type="submit"
                                                    onclick="return confirm('Are you sure you want to resend the password setup invitation?');"
                                                    style="background: #4338ca !important;
                                                    color: #ffffff !important;
                                                    display: block !important;
                                                    width: 100%;
                                                    padding: 12px 8px;
                                                    border-radius: 8px;
                                                    font-size: 12px;
                                                    font-weight: bold;
                                                    text-align: center;
                                                    border: none;
                                                    cursor: pointer;">

                                                    RESEND INVITATION

                                                </button>


                                                </form>

                                            @endif
{{-- RESET STAFF PASSWORD --}}
@if(
    auth()->user()->hasRole('super-administrator') &&
    auth()->user()->hasPermission('users.update') &&
    !$member->hasRole('super-administrator') &&
    $member->approval_status === 'approved' &&
    $member->is_active
)
    <form method="POST"
          action="{{ route('admin.staff.send-password-reset', $member->id) }}"
          class="w-full"
          onsubmit="return confirm('Send a password reset link to {{ $member->email }}?');">

        @csrf

        <button type="submit"
                class="block w-full rounded-lg bg-orange-600 px-3 py-2 text-xs font-semibold text-white hover:bg-orange-700">

            RESET PASSWORD

        </button>

    </form>

@endif

{{-- RESET DOCTOR PASSWORD --}}
@if(
    auth()->user()->hasRole('super-administrator') &&
    auth()->user()->hasPermission('users.update') &&
    !$member->hasRole('super-administrator') &&
    $member->hasRole('doctor') &&
    $member->approval_status === 'approved' &&
    $member->is_active
)

    <form method="POST"
          action="{{ route('admin.staff.send-password-reset', $member->id) }}"
          class="w-full"
          onsubmit="return confirm('Send a password reset link to this doctor?');">

        @csrf

        <button type="submit"
                style="display:block !important;
                       width:100% !important;
                       background:#ea580c !important;
                       color:#ffffff !important;
                       padding:12px 8px !important;
                       border-radius:8px !important;
                       font-size:12px !important;
                       font-weight:bold !important;
                       text-align:center !important;
                       border:none !important;
                       cursor:pointer !important;">
            RESET PASSWORD
        </button>

    </form>

@endif
                                        {{-- REJECTED STATUS --}}
                                            @if(
                                                auth()->user()->hasRole('super-administrator') &&
                                                auth()->user()->hasPermission('users.update') &&
                                                $member->approval_status === 'rejected'
                                            )

                                                <span class="text-xs text-red-600 font-medium">
                                                    REJECTED
                                                </span>

                                            @endif

                                            {{-- VIEW ONLY --}}
                                            @if(
                                                !$member->hasRole('super-administrator') &&
                                                !auth()->user()->hasPermission('users.update')
                                            )

                                                <span class="text-xs text-gray-400">
                                                    View only
                                                </span>

                                            @endif

                                        </div>

                                    </td>

                                    {{-- STAFF NAME --}}
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                        {{ $member->name }}
                                    </td>

                                    {{-- EMAIL ADDRESS --}}
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $member->email }}
                                    </td>

                                    {{-- STAFF CATEGORY --}}
                                    <td class="px-4 py-3 text-sm">

                                        @if($member->staff_category === 'pnp')
                                            Permanent & Pensionable
                                        @elseif($member->staff_category === 'locum')
                                            Locum Staff
                                        @else
                                            Not specified
                                        @endif

                                    </td>

                                    {{-- STAFF NUMBER --}}
                                    <td class="px-4 py-3 text-sm text-gray-700">

                                        {{ $member->staff_category === 'pnp'
                                            ? ($member->ippis_number ?? '-')
                                            : ($member->lcm_number ?? '-') }}

                                    </td>

                                    {{-- DEPARTMENT --}}
                                    <td class="px-4 py-3 text-sm text-gray-700">

                                        {{ $member->departments->pluck('name')->join(', ') ?: '-' }}

                                    </td>

                                    {{-- ROLE --}}
                                    <td class="px-4 py-3 text-sm text-gray-700">

                                        {{ $member->roles->pluck('name')->join(', ') ?: '-' }}

                                    </td>

                                    {{-- APPROVAL STATUS --}}
                                    <td class="px-4 py-3 text-center">

                                        @if($member->approval_status === 'pending')

                                            <span class="inline-block rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                                                Pending Approval
                                            </span>

                                        @elseif($member->approval_status === 'approved')

                                            <span class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                Approved
                                            </span>

                                        @elseif($member->approval_status === 'rejected')

                                            <span class="inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                Rejected
                                            </span>

                                        @else

                                            <span class="text-xs text-gray-500">
                                                Unknown
                                            </span>

                                        @endif

                                        {{-- REVIEW INFORMATION --}}
                                        @if($member->reviewed_at)

                                            <p class="mt-2 text-xs text-gray-500">
                                                Reviewed:
                                                {{ $member->reviewed_at->format('d M Y') }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                By:
                                                {{ $member->reviewer?->name ?? 'Administrator' }}
                                            </p>

                                        @endif

                                        {{-- REJECTION REASON --}}
                                        @if(
                                            $member->approval_status === 'rejected' &&
                                            $member->rejection_reason
                                        )

                                            <details class="mt-2 text-left">

                                                <summary class="cursor-pointer text-xs text-red-700 font-medium">
                                                    View rejection reason
                                                </summary>

                                                <p class="mt-1 rounded bg-red-50 p-2 text-xs text-red-700">
                                                    {{ $member->rejection_reason }}
                                                </p>

                                            </details>

                                        @endif

                                    </td>

                                    {{-- ACCOUNT STATUS --}}
                                    <td class="px-4 py-3 text-center">

                                        @if($member->is_active)

                                            <span class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                Active
                                            </span>

                                        @else

                                            <span class="inline-block rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="10"
                                        class="px-4 py-10 text-center text-gray-500">

                                        No staff records found.

                                        Use Register New Staff to add the first staff member.

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                <div class="mt-6">
                    {{ $staff->links() }}
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
