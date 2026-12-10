<?php

namespace App\Http\Controllers\PatientPortal;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PatientPortalDashboardController extends Controller
{
    /**
     * Display the patient portal dashboard.
     */
    public function index()
    {
        $patientAccount = Auth::guard('patient')->user();

        $patient = $patientAccount->patient;

        $upcomingAppointments = $patient->appointments()
            ->whereDate('appointment_date', '>=', today())
            ->whereNotIn('status', [
                'cancelled',
                'rejected',
                'completed',
                'no_show',
                'rescheduled',
            ])
            ->with(['doctor', 'department', 'unit'])
            ->orderBy('appointment_date')
            ->orderBy('start_time')
            ->get();

        $totalAppointments = $patient->appointments()->count();

        $pendingAppointments = $patient->appointments()
            ->where('status', 'pending')
            ->count();

        $completedAppointments = $patient->appointments()
            ->where('status', 'completed')
            ->count();

        return view('patient-portal.dashboard', compact(
            'patientAccount',
            'patient',
            'upcomingAppointments',
            'totalAppointments',
            'pendingAppointments',
            'completedAppointments'
        ));
    }
}

