<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Unit extends Model
{
    protected $fillable = [
        'department_id',
        'name',
        'code',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Parent department
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    // Staff members assigned to this unit
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'unit_user');
    }

    // Unit leadership history
    public function leaderships(): HasMany
    {
        return $this->hasMany(UnitLeadership::class);
    }

    // Current unit leadership
    public function currentLeadership(): HasOne
    {
        return $this->hasOne(UnitLeadership::class)
            ->where('status', 'active');
    }

    // Doctors' availability schedules in this unit
    public function doctorAvailabilities(): HasMany
    {
        return $this->hasMany(DoctorAvailability::class);
    }

    // Appointments assigned to this unit
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    // Unit closures and blocked periods
    public function appointmentBlocks(): HasMany
    {
        return $this->hasMany(AppointmentBlock::class);
    }
}
