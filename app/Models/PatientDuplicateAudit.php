<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientDuplicateAudit extends Model
{
    protected $fillable = [
        'review_id',
        'performed_by',
        'action',
        'previous_status',
        'new_status',
        'reason',
        'additional_data',
        'performed_at',
    ];

    protected function casts(): array
    {
        return [
            'additional_data' => 'array',
            'performed_at' => 'datetime',
        ];
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(
            PatientDuplicateReview::class,
            'review_id'
        );
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
