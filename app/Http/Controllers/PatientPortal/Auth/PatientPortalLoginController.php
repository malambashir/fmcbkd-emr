<?php

namespace App\Http\Controllers\PatientPortal\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PatientPortalLoginController extends Controller
{
    /**
     * Display the patient login page.
     */
    public function create()
    {
        return view('patient-portal.auth.login');
    }

    /**
     * Authenticate a patient.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['account_status'] = 'active';

        if (!Auth::guard('patient')->attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Invalid login details or your patient account is not active.',
            ]);
        }

        $request->session()->regenerate();

        $patientAccount = Auth::guard('patient')->user();

        $patientAccount->update([
            'last_login_at' => now(),
        ]);

        return redirect()->intended(
            route('patient-portal.dashboard')
        );
    }

    /**
     * Log out a patient.
     */
    public function destroy(Request $request)
    {
        Auth::guard('patient')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('patient-portal.login')
            ->with('success', 'You have been logged out successfully.');
    }
}
