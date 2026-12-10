

<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Your staff account at Federal Medical Centre Birnin Kudu
        has been approved.

        Please create your password to activate your account.
    </div>

    <div class="mb-4">
        <strong>Staff Name:</strong> {{ $staff->name }}
    </div>

    <form method="POST" action="{{ route('staff.activation.store') }}">
        @csrf

        <input type="hidden" name="user_id" value="{{ $staff->id }}">
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <x-input-label for="password" value="Create Password" />

            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                autofocus
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label
                for="password_confirmation"
                value="Confirm Password"
            />

            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button>
                Activate My Account
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
