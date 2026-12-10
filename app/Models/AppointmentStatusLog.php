<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppointmentStatusLog extends Model
{
    protected $fillable = [
        'appointment_id',
        'previous_status',
        'new_status',
        'performed_by',
        'action',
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

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
