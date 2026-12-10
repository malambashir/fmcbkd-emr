
<x-app-layout>

    {{-- PAGE HEADER --}}
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    Staff Registration
                </h2>
                <p class="text-xs text-slate-500">
                    Federal Medical Centre Birnin Kudu
                </p>
            </div>

            <a href="{{ route('admin.staff.index') }}"
               class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                Staff Directory
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-100 py-3">
        <div class="mx-auto max-w-6xl px-3 sm:px-5">

            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                {{-- FORM TITLE --}}
                <div class="bg-[#123B70] px-5 py-4 text-white">
                    <h3 class="text-lg font-bold">
                        Register New Staff
                    </h3>
                    <p class="mt-1 text-xs text-blue-100">
                        Enter the staff member's official information and organizational details.
                    </p>
                </div>

                <div class="p-4 sm:p-5">

                    {{-- VALIDATION ERRORS --}}
                    @if ($errors->any())
                        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                            <strong>Please correct the following errors:</strong>
                            <ul class="mt-1 list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.staff.store') }}">
                        @csrf

                        {{-- SECTION 1: PERSONAL INFORMATION --}}
                        <section class="mb-5">

                            <div class="mb-3 flex items-center gap-3 border-b border-slate-200 pb-2">
                                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-blue-100 text-sm font-bold text-blue-900">
                                    01
                                </span>
                                <div>
                                    <h4 class="text-base font-bold text-slate-800">
                                        Personal and Contact Information
                                    </h4>
                                    <p class="text-xs text-slate-500">
                                        Basic identification and contact details
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

                                {{-- FULL NAME --}}
                                <div class="min-w-0">
                                    <label for="name" class="mb-1 block text-sm font-semibold text-slate-700">
                                        Full Name <span class="text-red-600">*</span>
                                    </label>
                                    <input
                                        id="name"
                                        type="text"
                                        name="name"
                                        value="{{ old('name') }}"
                                        required
                                        maxlength="255"
                                        autocomplete="name"
                                        placeholder="Enter full name"
                                        class="h-10 w-full rounded-lg border border-slate-300 px-3 text-sm shadow-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>

                                {{-- EMAIL --}}
                                <div class="min-w-0">
                                    <label for="email" class="mb-1 block text-sm font-semibold text-slate-700">
                                        Official Email Address <span class="text-red-600">*</span>
                                    </label>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        maxlength="255"
                                        autocomplete="email"
                                        placeholder="example@fmcbkd.gov.ng"
                                        class="h-10 w-full rounded-lg border border-slate-300 px-3 text-sm shadow-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>

                            </div>
                        </section>

                        {{-- SECTION 2: EMPLOYMENT INFORMATION --}}
                        <section class="mb-5">

                            <div class="mb-3 flex items-center gap-3 border-b border-slate-200 pb-2">
                                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-blue-100 text-sm font-bold text-blue-900">
                                    02
                                </span>
                                <div>
                                    <h4 class="text-base font-bold text-slate-800">
                                        Employment Information
                                    </h4>
                                    <p class="text-xs text-slate-500">
                                        Staff category and organizational placement
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-4">

                                {{-- STAFF CATEGORY --}}
                                <div class="min-w-0">
                                    <label for="staff_category" class="mb-1 block text-sm font-semibold text-slate-700">
                                        Staff Category <span class="text-red-600">*</span>
                                    </label>
                                    <select
                                        name="staff_category"
                                        id="staff_category"
                                        required
                                        class="h-10 w-full min-w-0 rounded-lg border border-slate-300 bg-white px-2 text-sm shadow-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                                    >
                                        <option value="">Select Category</option>
                                        <option value="pnp" @selected(old('staff_category') === 'pnp')>
                                            Permanent & Pensionable
                                        </option>
                                        <option value="locum" @selected(old('staff_category') === 'locum')>
                                            Locum Staff
                                        </option>
                                    </select>
                                </div>

                                {{-- IPPIS NUMBER --}}
                                <div id="ippis_field" class="hidden min-w-0">
                                    <label for="ippis_number" class="mb-1 block text-sm font-semibold text-slate-700">
                                        IPPIS Number <span class="text-red-600">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="ippis_number"
                                        id="ippis_number"
                                        value="{{ old('ippis_number') }}"
                                        maxlength="50"
                                        placeholder="Enter IPPIS"
                                        class="h-10 w-full min-w-0 rounded-lg border border-slate-300 px-2 text-sm shadow-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>

                                {{-- LCM NUMBER --}}
                                <div id="lcm_field" class="hidden min-w-0">
                                    <label for="lcm_number" class="mb-1 block text-sm font-semibold text-slate-700">
                                        LCM Number <span class="text-red-600">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="lcm_number"
                                        id="lcm_number"
                                        value="{{ old('lcm_number') }}"
                                        maxlength="50"
                                        placeholder="Enter LCM"
                                        class="h-10 w-full min-w-0 rounded-lg border border-slate-300 px-2 text-sm shadow-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>

                                {{-- DEPARTMENT --}}
                                <div class="min-w-0">
                                    <label for="department_id" class="mb-1 block text-sm font-semibold text-slate-700">
                                        Department <span class="text-red-600">*</span>
                                    </label>
                                    <select
                                        name="department_id"
                                        id="department_id"
                                        required
                                        class="h-10 w-full min-w-0 rounded-lg border border-slate-300 bg-white px-2 text-sm shadow-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                                    >
                                        <option value="">Select Department</option>
                                        @foreach ($departments as $department)
                                            <option
                                                value="{{ $department->id }}"
                                                @selected(old('department_id') == $department->id)
                                            >
                                                {{ $department->name }} ({{ $department->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- UNIT --}}
                                <div class="min-w-0">
                                    <label for="unit_id" class="mb-1 block text-sm font-semibold text-slate-700">
                                        Unit <span class="font-normal text-slate-400">(Optional)</span>
                                    </label>
                                    <select
                                        name="unit_id"
                                        id="unit_id"
                                        class="h-10 w-full min-w-0 rounded-lg border border-slate-300 bg-white px-2 text-sm shadow-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                                    >
                                        <option value="">Select Unit</option>
                                        @foreach ($units as $unit)
                                            <option
                                                value="{{ $unit->id }}"
                                                data-department="{{ $unit->department_id }}"
                                                @selected(old('unit_id') == $unit->id)
                                            >
                                                {{ $unit->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Optional assignment.
                                    </p>
                                </div>

                            </div>
                        </section>

                        {{-- SECTION 3: ROLE ASSIGNMENT --}}
                        @if (
                            auth()->user()->hasRole('super-administrator') &&
                            auth()->user()->hasPermission('users.assign-roles')
                        )
                            <section class="mb-5">

                                <div class="mb-3 flex items-center gap-3 border-b border-slate-200 pb-2">
                                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-blue-100 text-sm font-bold text-blue-900">
                                        03
                                    </span>
                                    <div>
                                        <h4 class="text-base font-bold text-slate-800">
                                            Professional / Administrative Roles
                                        </h4>
                                        <p class="text-xs text-slate-500">
                                            Select one or more roles for this staff member
                                        </p>
                                    </div>
                                </div>

                                <div class="max-w-2xl">
                                    <label for="role_ids" class="mb-1 block text-sm font-semibold text-slate-700">
                                        Assign Roles <span class="text-red-600">*</span>
                                    </label>

                                    <select
                                        name="role_ids[]"
                                        id="role_ids"
                                        multiple
                                        required
                                        size="6"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                                    >
                                        @foreach ($roles as $role)
                                            <option
                                                value="{{ $role->id }}"
                                                @selected(in_array($role->id, old('role_ids', [])))
                                            >
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <p class="mt-2 text-xs text-slate-500">
                                        Hold Ctrl (Windows) while clicking to select multiple roles.
                                        The Super Administrator role is excluded for security.
                                    </p>
                                </div>

                            </section>
                        @endif

                        {{-- SECTION 4: ACCOUNT INFORMATION --}}
                        <section class="mb-5">

                            <div class="mb-3 flex items-center gap-3 border-b border-slate-200 pb-2">
                                <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-blue-100 text-sm font-bold text-blue-900">
                                    04
                                </span>
                                <div>
                                    <h4 class="text-base font-bold text-slate-800">
                                        Account Information
                                    </h4>
                                    <p class="text-xs text-slate-500">
                                        Super Administrator approval and secure password setup
                                    </p>
                                </div>
                            </div>

                            <div class="rounded-lg border border-blue-200 bg-blue-50 p-3">
                                <div class="flex items-start gap-3">

                                    <svg class="h-5 w-5 flex-shrink-0 text-blue-700"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>

                                    <div>
                                        <h5 class="text-sm font-bold text-blue-900">
                                            Account Approval and Password Setup
                                        </h5>

                                        <p class="mt-1 text-xs leading-relaxed text-blue-800">
                                            The staff account will remain inactive and pending
                                            approval after registration. Only the Super Administrator
                                            can approve or reject the account. Following approval,
                                            a secure password setup invitation will be issued.
                                            The account becomes active only after successful
                                            password setup and confirmation of an assigned role.
                                        </p>
                                    </div>

                                </div>
                            </div>

                        </section>

                        {{-- ACTION BUTTONS --}}
                        <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-4 sm:flex-row sm:items-center sm:justify-between">

                            <a href="{{ route('admin.staff.index') }}"
                               class="inline-flex justify-center rounded-lg bg-slate-100 px-7 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="inline-flex justify-center rounded-lg bg-[#123B70] px-8 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                                Register Staff
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

    {{-- DYNAMIC STAFF CATEGORY AND UNIT FIELDS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const category = document.getElementById('staff_category');

            const ippisField = document.getElementById('ippis_field');
            const lcmField = document.getElementById('lcm_field');

            const ippisInput = document.getElementById('ippis_number');
            const lcmInput = document.getElementById('lcm_number');

            const department = document.getElementById('department_id');
            const unit = document.getElementById('unit_id');

            // SHOW THE CORRECT STAFF IDENTIFICATION FIELD
            function updateStaffCategory() {

                const isPnp = category.value === 'pnp';
                const isLocum = category.value === 'locum';

                ippisField.classList.toggle('hidden', !isPnp);
                lcmField.classList.toggle('hidden', !isLocum);

                ippisInput.required = isPnp;
                lcmInput.required = isLocum;

                ippisInput.disabled = !isPnp;
                lcmInput.disabled = !isLocum;

                if (!isPnp) {
                    ippisInput.value = '';
                }

                if (!isLocum) {
                    lcmInput.value = '';
                }
            }

            // FILTER UNITS BY SELECTED DEPARTMENT
            function filterUnits() {

                Array.from(unit.options).forEach(option => {

                    if (!option.value) {
                        return;
                    }

                    const matches =
                        option.dataset.department === department.value;

                    option.hidden = !matches;
                    option.disabled = !matches;

                });

                if (
                    unit.selectedOptions.length &&
                    unit.selectedOptions[0].disabled
                ) {
                    unit.value = '';
                }
            }

            category.addEventListener('change', updateStaffCategory);
            department.addEventListener('change', filterUnits);

            updateStaffCategory();
            filterUnits();

        });
    </script>

</x-app-layout>
