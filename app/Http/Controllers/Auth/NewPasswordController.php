<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset form.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', [
            'request' => $request,
        ]);
    }

    /**
     * Process password reset.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $user = User::where('email', $request->input('email'))
            ->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'The password reset request is invalid or has expired.',
                ]);
        }

        if ($user->approval_status !== 'approved') {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Your staff account has not been approved. Please contact the Hospital ICT Unit or Super Administrator.',
                ]);
        }

       if (!$user->roles()->where('is_active', true)->exists()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Your account has no assigned staff role. Please contact the Super Administrator.',
                ]);
        }

        // Remember the authenticated user before processing the reset.
        $currentAuthenticatedUserId = Auth::id();

        $resetUser = null;

        $credentials = $request->only(
            'email',
            'password',
            'password_confirmation',
            'token'
        );

        $status = Password::reset(
            $credentials,
            function (User $user) use ($request, &$resetUser) {

                if (
                    $user->approval_status !== 'approved' ||
                    !$user->roles()->where('is_active', true)->exists()
                ) {
                    throw ValidationException::withMessages([
                        'email' => 'Your account is not eligible for password setup. Please contact the Super Administrator.',
                    ]);
                }

                // Use the User model's hashed password cast.
                $user->forceFill([
                'password' => $request->password,
                'remember_token' => Str::random(60),
                'email_verified_at' => $user->email_verified_at ?? now(),
                ]);

                $user->save();

                $resetUser = $user;

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {

            // Log out the current browser session only when
            // the password being reset belongs to that session.
            if (
                $currentAuthenticatedUserId !== null &&
                $resetUser !== null &&
                (int) $currentAuthenticatedUserId === (int) $resetUser->id
            ) {
                Auth::logout();

                $request->session()->invalidate();

                $request->session()->regenerateToken();
            }

            // If another account is currently logged in,
            // do not log that account out.
            if (Auth::check()) {
                return redirect()
                    ->route('dashboard')
                    ->with(
                        'status',
                        'The password for ' . $resetUser->email . ' was reset successfully.'
                    );
            }

            return redirect()
                ->route('login')
                ->with(
                    'status',
                    'Your password has been reset successfully. Please log in using your new password.'
                );
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => __($status),
            ]);
    }
}
