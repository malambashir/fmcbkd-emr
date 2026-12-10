<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ClinicalEncounter extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'patient_id',
        'attending_user_id',
        'encounter_number',
        'encounter_date',
        'encounter_type',
        'status',
        'chief_complaint',
        'history_of_present_illness',
        'relevant_medical_history',
        'clinical_examination',
        'assessment',
        'plan',
        'department_name',
        'consultation_location',
        'completed_at',
        'completed_by',
    ];

    protected function casts(): array
    {
        return [
            'encounter_date' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function attendingUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'attending_user_id');
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    // Appointment associated with this clinical encounter
    public function appointment(): HasOne
    {
        return $this->hasOne(Appointment::class, 'clinical_encounter_id');
    }

    public function vitalSigns(): HasMany
    {
        return $this->hasMany(ClinicalVitalSign::class);
    }

    public function diagnoses(): HasMany
    {
        return $this->hasMany(ClinicalDiagnosis::class);
    }

    public function treatmentPlans(): HasMany
    {
        return $this->hasMany(ClinicalTreatmentPlan::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ClinicalNote::class);
    }
}
