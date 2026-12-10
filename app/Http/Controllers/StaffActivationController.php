<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StaffActivationController extends Controller
{
    /**
     * Display the staff account activation form.
     */
    public function show(int $user, string $token)
    {
        $staff = User::find($user);

        if (!$staff || !$this->validActivationToken($staff, $token)) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'This activation link is invalid, expired or has already been used. Please contact the ICT Unit for assistance.',
                ]);
        }

        if ($staff->approval_status !== 'approved') {
            abort(403, 'This staff account has not been approved.');
        }

        if (!$staff->roles()->where('roles.is_active', true)->exists()) {
            abort(403, 'This staff account has no active assigned role. Please contact the ICT Unit.');
        }

        return view('auth.activate-staff', [
            'staff' => $staff,
            'token' => $token,
        ]);
    }

    /**
     * Validate the submitted password and activate the staff account.
     */
    public function activate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'token' => ['required', 'string', 'size:64'],
            'password' => ['required', 'string', 'confirmed', 'min:12'],
        ]);

        $validated = $validator->validate();

        $result = DB::transaction(function () use ($validated) {
            $staff = User::whereKey($validated['user_id'])
                ->lockForUpdate()
                ->first();

            if (!$staff || !$this->validActivationToken($staff, $validated['token'])) {
                return 'invalid';
            }

            if ($staff->approval_status !== 'approved') {
                return 'not_approved';
            }

            if (!$staff->roles()->where('roles.is_active', true)->exists()) {
                return 'no_active_role';
            }

            if ($staff->is_active) {
                return 'already_active';
            }

            $staff->forceFill([
                'password' => Hash::make($validated['password']),
                'email_verified_at' => $staff->email_verified_at ?? now(),
                'is_active' => true,
            ])->save();

            DB::table('staff_activation_tokens')
                ->where('user_id', $staff->id)
                ->delete();

            return 'activated';
        });

        if ($result !== 'activated') {
            $messages = [
                'invalid' => 'The activation link is invalid, expired or has already been used.',
                'not_approved' => 'This staff account has not been approved.',
                'no_active_role' => 'This staff account has no active assigned role. Please contact the ICT Unit.',
                'already_active' => 'This staff account is already active. You can sign in.',
            ];

            throw ValidationException::withMessages([
                'email' => $messages[$result] ?? 'Account activation could not be completed.',
            ]);
        }

        Log::info('Staff account activated successfully.', [
            'user_id' => $validated['user_id'],
            'activated_at' => now()->toDateTimeString(),
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Your staff account has been activated successfully. You can now sign in.');
    }

    /**
     * Check whether the supplied activation token is valid.
     */
    private function validActivationToken(User $staff, string $plainToken): bool
    {
        $record = DB::table('staff_activation_tokens')
            ->where('user_id', $staff->id)
            ->first();

        if (!$record) {
            return false;
        }

        if (now()->greaterThanOrEqualTo($record->expires_at)) {
            return false;
        }

        return hash_equals(
            $record->token,
            hash('sha256', $plainToken)
        );
    }
}
