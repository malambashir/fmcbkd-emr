<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientDuplicateReview extends Model
{
    protected $fillable = [
        'matched_patient_id',
        'patient_data',
        'requested_by',
        'reviewed_by',
        'status',
        'review_reason',
        'created_patient_id',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'patient_data' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function matchedPatient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'matched_patient_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function createdPatient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'created_patient_id');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(PatientDuplicateAudit::class, 'review_id');
    }
}
