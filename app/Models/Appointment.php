<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appointment extends Model
{
    protected $fillable = [
        'appointment_reference',
        'patient_id',
        'doctor_id',
        'department_id',
        'unit_id',
        'booking_source',
        'booked_by',
        'patient_portal_account_id',
        'referred_by',
        'appointment_date',
        'start_time',
        'end_time',
        'reason_for_visit',
        'additional_notes',
        'status',
        'confirmed_by',
        'confirmed_at',
        'cancelled_by',
        'cancellation_reason',
        'clinical_encounter_id',
        'rescheduled_from_id',
        'checked_in_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'confirmed_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function bookedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'booked_by');
    }

    public function patientPortalAccount(): BelongsTo
    {
        return $this->belongsTo(
            PatientPortalAccount::class,
            'patient_portal_account_id'
        );
    }

    public function referredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function clinicalEncounter(): BelongsTo
    {
        return $this->belongsTo(
            ClinicalEncounter::class,
            'clinical_encounter_id'
        );
    }

    public function rescheduledFrom(): BelongsTo
    {
        return $this->belongsTo(
            self::class,
            'rescheduled_from_id'
        );
    }

    public function rescheduledAppointments(): HasMany
    {
        return $this->hasMany(
            self::class,
            'rescheduled_from_id'
        );
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(AppointmentStatusLog::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppointmentNotification::class);
    }
}
