<?php

namespace App\Http\Controllers;

use App\Models\ClinicalEncounter;
use App\Models\ClinicalVitalSign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClinicalVitalSignController extends Controller
{
    /**
     * Display the vital signs entry form.
     */
    public function create(ClinicalEncounter $encounter)
    {
        abort_unless(
            Auth::user()->hasPermission('clinical.vitals.record'),
            403
        );

        abort_unless(
            in_array($encounter->status, ['open', 'in_progress']),
            403,
            'Vital signs cannot be recorded for this encounter.'
        );

        $encounter->load('patient');

        return view('clinical.vitals.create', compact('encounter'));
    }

    /**
     * Save vital signs for a clinical encounter.
     */
    public function store(Request $request, ClinicalEncounter $encounter)
    {
        abort_unless(
            Auth::user()->hasPermission('clinical.vitals.record'),
            403
        );

        if (!in_array($encounter->status, ['open', 'in_progress'])) {
            return back()->with(
                'error',
                'Vital signs cannot be recorded for a completed or cancelled encounter.'
            );
        }

        $validated = $request->validate([
            'temperature' => 'nullable|numeric|between:25,45',
            'pulse_rate' => 'nullable|integer|between:20,250',
            'respiratory_rate' => 'nullable|integer|between:5,80',
            'blood_pressure_systolic' => 'nullable|integer|between:40,300',
            'blood_pressure_diastolic' => 'nullable|integer|between:20,200',
            'oxygen_saturation' => 'nullable|numeric|between:0,100',
            'weight' => 'nullable|numeric|between:0.1,500',
            'height' => 'nullable|numeric|between:20,250',
            'additional_observations' => 'nullable|string|max:5000',
        ]);

        if (
            isset($validated['blood_pressure_systolic']) &&
            isset($validated['blood_pressure_diastolic']) &&
            $validated['blood_pressure_systolic'] <= $validated['blood_pressure_diastolic']
        ) {
            return back()
                ->withErrors([
                    'blood_pressure_systolic' =>
                        'Systolic blood pressure must be greater than diastolic blood pressure.'
                ])
                ->withInput();
        }

        $bmi = null;

        if (
            !empty($validated['weight']) &&
            !empty($validated['height'])
        ) {
            $heightInMetres = $validated['height'] / 100;

            $bmi = round(
                $validated['weight'] / ($heightInMetres * $heightInMetres),
                2
            );
        }

        DB::transaction(function () use (
            $validated,
            $encounter,
            $bmi
        ) {
            ClinicalVitalSign::create([
                'clinical_encounter_id' => $encounter->id,
                'patient_id' => $encounter->patient_id,
                'recorded_by' => Auth::id(),

                'temperature' => $validated['temperature'] ?? null,
                'pulse_rate' => $validated['pulse_rate'] ?? null,
                'respiratory_rate' => $validated['respiratory_rate'] ?? null,

                'blood_pressure_systolic' =>
                    $validated['blood_pressure_systolic'] ?? null,

                'blood_pressure_diastolic' =>
                    $validated['blood_pressure_diastolic'] ?? null,

                'oxygen_saturation' =>
                    $validated['oxygen_saturation'] ?? null,

                'weight' => $validated['weight'] ?? null,
                'height' => $validated['height'] ?? null,
                'bmi' => $bmi,

                'additional_observations' =>
                    $validated['additional_observations'] ?? null,

                'recorded_at' => now(),
            ]);
        });

        return redirect()
            ->route('clinical.encounters.show', $encounter)
            ->with('success', 'Vital signs recorded successfully.');
    }
}
