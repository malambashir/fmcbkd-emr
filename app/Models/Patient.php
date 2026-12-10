<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'sex',
        'marital_status',
        'occupation',
        'nationality',
        'phone',
        'alternate_phone',
        'email',
        'residential_address',
        'state',
        'lga',
        'status',
        'registered_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }

    /**
     * Staff member who registered the patient.
     */
    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    /**
     * Patient's next-of-kin records.
     */
    public function nextOfKin(): HasMany
    {
        return $this->hasMany(PatientNextOfKin::class);
    }

    /**
     * Patient's clinical encounters.
     */
    public function clinicalEncounters(): HasMany
    {
        return $this->hasMany(ClinicalEncounter::class);
    }

    /**
     * Patient's appointments.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Patient's online portal account.
     */
    public function patientPortalAccount(): HasOne
    {
        return $this->hasOne(PatientPortalAccount::class);
    }

    /**
     * Calculate patient age from date of birth.
     */
    public function getAgeAttribute(): ?int
    {
        if (!$this->date_of_birth) {
            return null;
        }

        return $this->date_of_birth->age;
    }
}
