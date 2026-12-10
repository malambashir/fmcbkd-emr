<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\AppointmentBlock;
use App\Models\AppointmentStatusLog;
use App\Models\Department;
use App\Models\DoctorAvailability;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    /**
     * Appointment statuses that occupy a doctor's time slot.
     */
    private const ACTIVE_STATUSES = [
        'pending',
        'confirmed',
        'checked_in',
        'waiting',
        'in_consultation',
    ];

    /**
     * Display the appointment directory.
     */
    public function index(Request $request)
    {
        abort_unless(
            $request->user()->hasPermission('appointments.view'),
            403,
            'You are not authorised to view appointments.'
        );

        $search = $request->input('search');
        $status = $request->input('status');
        $appointmentDate = $request->input('appointment_date');

        $appointments = Appointment::query()
            ->with(['patient', 'doctor', 'department'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where(
                        'appointment_reference',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhereHas('patient', function ($patientQuery) use ($search) {
                        $patientQuery
                            ->where('hospital_number', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('doctor', function ($doctorQuery) use ($search) {
                        $doctorQuery->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($appointmentDate, function ($query, $date) {
                $query->whereDate('appointment_date', $date);
            })
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->paginate(15)
            ->withQueryString();

        $totalAppointments = Appointment::count();

        $pendingAppointments = Appointment::where(
            'status',
            'pending'
        )->count();

        $todayAppointments = Appointment::whereDate(
            'appointment_date',
            today()
        )->count();

        return view('appointments.index', compact(
            'appointments',
            'search',
            'status',
            'appointmentDate',
            'totalAppointments',
            'pendingAppointments',
            'todayAppointments'
        ));
    }

    /**
     * Display the appointment registration form
     * and retrieve available appointment slots.
     */
    public function create(Request $request)
    {
        abort_unless(
            $request->user()->hasPermission('appointments.create'),
            403,
            'You are not authorised to create appointments.'
        );

        $patients = Patient::where('status', 'active')
            ->orderBy('first_name')
            ->get();

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $doctors = User::where('is_active', true)
            ->whereHas('roles', function ($query) {
                $query->where('slug', 'doctor');
            })
            ->orderBy('name')
            ->get();

        $availableSlots = [];

        if (
            $request->filled('doctor_id') &&
            $request->filled('department_id') &&
            $request->filled('appointment_date')
        ) {
            $validated = $request->validate([
                'doctor_id' => [
                    'required',
                    'integer',
                    'exists:users,id',
                ],
                'department_id' => [
                    'required',
                    'integer',
                    'exists:departments,id',
                ],
                'appointment_date' => [
                    'required',
                    'date',
                    'after_or_equal:today',
                ],
            ]);

            $doctor = User::whereKey($validated['doctor_id'])
                ->where('is_active', true)
                ->whereHas('roles', function ($query) {
                    $query->where('slug', 'doctor');
                })
                ->exists();

            $department = Department::whereKey(
                $validated['department_id']
            )
                ->where('is_active', true)
                ->exists();

            if ($doctor && $department) {
                $availableSlots = $this->getAvailableSlots(
                    (int) $validated['doctor_id'],
                    (int) $validated['department_id'],
                    $validated['appointment_date']
                );
            }
        }

        return view('appointments.create', compact(
            'patients',
            'departments',
            'doctors',
            'availableSlots'
        ));
    }

    /**
     * Save a new staff-created appointment.
     */
    public function store(Request $request)
    {
        abort_unless(
            $request->user()->hasPermission('appointments.create'),
            403,
            'You are not authorised to create appointments.'
        );

        $validated = $request->validate([
            'patient_id' => [
                'required',
                'integer',
                'exists:patients,id',
            ],
            'doctor_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'department_id' => [
                'required',
                'integer',
                'exists:departments,id',
            ],
            'appointment_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
            'start_time' => [
                'required',
                'date_format:H:i',
            ],
            'reason_for_visit' => [
                'nullable',
                'string',
                'max:500',
            ],
            'additional_notes' => [
                'nullable',
                'string',
            ],
        ]);

        $appointment = DB::transaction(function () use (
            $validated,
            $request
        ) {
            $patient = Patient::whereKey($validated['patient_id'])
                ->where('status', 'active')
                ->first();

            if (!$patient) {
                throw ValidationException::withMessages([
                    'patient_id' => 'The selected patient is not active.',
                ]);
            }

            $doctor = User::whereKey($validated['doctor_id'])
                ->where('is_active', true)
                ->whereHas('roles', function ($query) {
                    $query->where('slug', 'doctor');
                })
                ->first();

            if (!$doctor) {
                throw ValidationException::withMessages([
                    'doctor_id' => 'The selected doctor is not active or is not registered as a doctor.',
                ]);
            }

            $department = Department::whereKey(
                $validated['department_id']
            )
                ->where('is_active', true)
                ->first();

            if (!$department) {
                throw ValidationException::withMessages([
                    'department_id' => 'The selected department is not active.',
                ]);
            }

            $date = Carbon::parse(
                $validated['appointment_date']
            );

            // Retrieve and lock the matching doctor schedule.
            $availability = $this->findDoctorAvailability(
                $doctor->id,
                $department->id,
                $date,
                true
            );

            if (!$availability) {
                throw ValidationException::withMessages([
                    'appointment_date' => 'The doctor has no active clinic schedule for this date and department.',
                ]);
            }

            $duration = (int) $availability->appointment_duration;

            if ($duration <= 0) {
                throw ValidationException::withMessages([
                    'appointment_date' => 'The doctor appointment duration is not configured correctly.',
                ]);
            }

            $start = Carbon::parse(
                $date->toDateString() . ' ' . $validated['start_time']
            );

            $end = $start->copy()->addMinutes($duration);

            $scheduleStart = Carbon::parse(
                $date->toDateString() . ' ' . $availability->start_time
            );

            $scheduleEnd = Carbon::parse(
                $date->toDateString() . ' ' . $availability->end_time
            );

            // Check clinic opening and closing times.
            if (
                $start->lt($scheduleStart) ||
                $end->gt($scheduleEnd)
            ) {
                throw ValidationException::withMessages([
                    'start_time' => 'The selected appointment time is outside the doctor clinic hours.',
                ]);
            }

            // Prevent booking a time that has already passed.
            if ($date->isToday() && $start->lte(now())) {
                throw ValidationException::withMessages([
                    'start_time' => 'Please select a future appointment time.',
                ]);
            }

            // Ensure that the selected time follows the configured interval.
            $minutesFromOpening = $scheduleStart->diffInMinutes($start);

            if ($minutesFromOpening % $duration !== 0) {
                throw ValidationException::withMessages([
                    'start_time' => 'The selected time is not a valid appointment slot.',
                ]);
            }

            $startTime = $start->format('H:i:s');
            $endTime = $end->format('H:i:s');
            $appointmentDate = $date->toDateString();

            // Check doctor and department appointment blocks.
            if ($this->isSlotBlocked(
                $doctor->id,
                $department->id,
                $appointmentDate,
                $startTime,
                $endTime
            )) {
                throw ValidationException::withMessages([
                    'start_time' => 'The selected clinic period is blocked.',
                ]);
            }

            // Prevent overlapping active appointments.
            if ($this->hasOverlappingAppointment(
                $doctor->id,
                $appointmentDate,
                $startTime,
                $endTime
            )) {
                throw ValidationException::withMessages([
                    'start_time' => 'This appointment slot has already been booked.',
                ]);
            }

            // Enforce the configured daily session capacity.
            if ($availability->max_patients !== null) {
                $sessionCount = Appointment::where(
                    'doctor_id',
                    $doctor->id
                )
                    ->whereDate('appointment_date', $appointmentDate)
                    ->whereIn('status', self::ACTIVE_STATUSES)
                    ->count();

                if ($sessionCount >= $availability->max_patients) {
                    throw ValidationException::withMessages([
                        'appointment_date' => 'The doctor appointment capacity for this clinic session has been reached.',
                    ]);
                }
            }

            // Generate a unique appointment reference.
            do {
                $reference = 'APT-' .
                    now()->format('Ymd') . '-' .
                    Str::upper(Str::random(6));
            } while (
                Appointment::where(
                    'appointment_reference',
                    $reference
                )->exists()
            );

            // Create the appointment as pending.
            $appointment = Appointment::create([
                'appointment_reference' => $reference,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'department_id' => $department->id,
                'unit_id' => null,
                'booking_source' => 'internal',
                'booked_by' => $request->user()->id,
                'patient_portal_account_id' => null,
                'appointment_date' => $appointmentDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'reason_for_visit' => $validated['reason_for_visit'] ?? null,
                'additional_notes' => $validated['additional_notes'] ?? null,
                'status' => 'pending',
            ]);

            // Record the appointment creation in the audit trail.
            AppointmentStatusLog::create([
                'appointment_id' => $appointment->id,
                'previous_status' => null,
                'new_status' => 'pending',
                'performed_by' => $request->user()->id,
                'action' => 'appointment_created',
                'reason' => 'Appointment registered by hospital staff.',
                'additional_data' => [
                    'booking_source' => 'internal',
                    'appointment_reference' => $reference,
                ],
                'performed_at' => now(),
            ]);

            return $appointment;
        });

        return redirect()
            ->route('appointments.index')
            ->with(
                'success',
                'Appointment registered successfully. Reference: ' .
                $appointment->appointment_reference
            );
    }

    /**
     * Find the active schedule for a doctor and department.
     *
     * The unit is currently NULL because the hospital
     * is using department-level doctor availability.
     */
    private function findDoctorAvailability(
        int $doctorId,
        int $departmentId,
        Carbon $date,
        bool $lock = false
    ): ?DoctorAvailability {
        $dateString = $date->toDateString();

        $query = DoctorAvailability::where(
            'doctor_id',
            $doctorId
        )
            ->where('department_id', $departmentId)
            ->whereNull('unit_id')
            ->where('day_of_week', $date->dayOfWeek)
            ->where('is_active', true)
            ->where(function ($query) use ($dateString) {
                $query->whereNull('effective_from')
                    ->orWhereDate(
                        'effective_from',
                        '<=',
                        $dateString
                    );
            })
            ->where(function ($query) use ($dateString) {
                $query->whereNull('effective_until')
                    ->orWhereDate(
                        'effective_until',
                        '>=',
                        $dateString
                    );
            });

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    /**
     * Generate available appointment slots.
     */
    private function getAvailableSlots(
        int $doctorId,
        int $departmentId,
        string $appointmentDate
    ): array {
        $date = Carbon::parse($appointmentDate);

        $availability = $this->findDoctorAvailability(
            $doctorId,
            $departmentId,
            $date
        );

        if (!$availability) {
            return [];
        }

        $duration = (int) $availability->appointment_duration;

        if ($duration <= 0) {
            return [];
        }

        $dateString = $date->toDateString();

        $start = Carbon::parse(
            $dateString . ' ' . $availability->start_time
        );

        $finish = Carbon::parse(
            $dateString . ' ' . $availability->end_time
        );

        $slots = [];

        while (
            $start->copy()->addMinutes($duration)->lte($finish)
        ) {
            $slotEnd = $start->copy()->addMinutes($duration);

            $startTime = $start->format('H:i:s');
            $endTime = $slotEnd->format('H:i:s');

            $isPast = $date->isToday() && $start->lte(now());

            $overlap = $this->hasOverlappingAppointment(
                $doctorId,
                $dateString,
                $startTime,
                $endTime
            );

            $blocked = $this->isSlotBlocked(
                $doctorId,
                $departmentId,
                $dateString,
                $startTime,
                $endTime
            );

            if (!$isPast && !$overlap && !$blocked) {
                $slots[] = [
                    'start_time' => $start->format('H:i'),
                    'end_time' => $slotEnd->format('H:i'),
                ];
            }

            $start->addMinutes($duration);
        }

        return $slots;
    }

    /**
     * Check whether an appointment overlaps an existing appointment.
     */
    private function hasOverlappingAppointment(
        int $doctorId,
        string $appointmentDate,
        string $startTime,
        string $endTime
    ): bool {
        return Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $appointmentDate)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->exists();
    }

    /**
     * Check doctor-specific and department-wide blocked periods.
     */
    private function isSlotBlocked(
        int $doctorId,
        int $departmentId,
        string $appointmentDate,
        string $startTime,
        string $endTime
    ): bool {
        return AppointmentBlock::whereDate(
            'block_date',
            $appointmentDate
        )
            ->where('is_active', true)
            ->where(function ($query) use ($doctorId, $departmentId) {
                $query->where('doctor_id', $doctorId)
                    ->orWhere(function ($departmentQuery) use ($departmentId) {
                        $departmentQuery
                            ->whereNull('doctor_id')
                            ->where('department_id', $departmentId);
                    });
            })
            ->where(function ($query) use ($startTime, $endTime) {
                $query->whereNull('start_time')
                    ->orWhere(function ($timeQuery) use (
                        $startTime,
                        $endTime
                    ) {
                        $timeQuery
                            ->where('start_time', '<', $endTime)
                            ->where('end_time', '>', $startTime);
                    });
            })
            ->exists();
    }

    /**
     * Confirm a pending appointment.
     */
    public function confirm(Request $request, Appointment $appointment)
    {
        abort_unless(
            $request->user()->hasPermission('appointments.confirm'),
            403,
            'You are not authorised to confirm appointments.'
        );

        DB::transaction(function () use ($request, $appointment) {

            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($appointment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'appointment' => 'Only pending appointments can be confirmed.',
                ]);
            }

            $previousStatus = $appointment->status;

            $appointment->update([
                'status' => 'confirmed',
                'confirmed_by' => $request->user()->id,
                'confirmed_at' => now(),
            ]);

            AppointmentStatusLog::create([
                'appointment_id' => $appointment->id,
                'previous_status' => $previousStatus,
                'new_status' => 'confirmed',
                'performed_by' => $request->user()->id,
                'action' => 'appointment_confirmed',
                'reason' => 'Appointment confirmed by authorised hospital staff.',
                'additional_data' => [
                    'appointment_reference' => $appointment->appointment_reference,
                ],
                'performed_at' => now(),
            ]);
        });

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment confirmed successfully.');
    }

    /**
     * Cancel a pending or confirmed appointment.
     */
    public function cancel(Request $request, Appointment $appointment)
    {
        abort_unless(
            $request->user()->hasPermission('appointments.cancel'),
            403,
            'You are not authorised to cancel appointments.'
        );

        $validated = $request->validate([
            'cancellation_reason' => [
                'required',
                'string',
                'max:500',
            ],
        ]);

        DB::transaction(function () use (
            $request,
            $appointment,
            $validated
        ) {
            $appointment = Appointment::whereKey($appointment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($appointment->status, [
                'pending',
                'confirmed',
            ], true)) {
                throw ValidationException::withMessages([
                    'appointment' => 'Only pending or confirmed appointments can be cancelled.',
                ]);
            }

            $previousStatus = $appointment->status;

            $appointment->update([
                'status' => 'cancelled',
                'cancelled_by' => $request->user()->id,
                'cancellation_reason' => $validated['cancellation_reason'],
            ]);

            AppointmentStatusLog::create([
                'appointment_id' => $appointment->id,
                'previous_status' => $previousStatus,
                'new_status' => 'cancelled',
                'performed_by' => $request->user()->id,
                'action' => 'appointment_cancelled',
                'reason' => $validated['cancellation_reason'],
                'additional_data' => [
                    'appointment_reference' => $appointment->appointment_reference,
                ],
                'performed_at' => now(),
            ]);
        });

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }

}
