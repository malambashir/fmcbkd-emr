<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppointmentBlock extends Model
{
    protected $fillable = [
        'doctor_id',
        'department_id',
        'unit_id',
        'block_date',
        'start_time',
        'end_time',
        'block_type',
        'title',
        'reason',
        'created_by',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'block_date' => 'date',
            'is_active' => 'boolean',
        ];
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

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
