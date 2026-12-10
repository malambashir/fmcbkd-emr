<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Department extends Model
{
    // Department units
    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    // Department leadership history
    public function leaderships(): HasMany
    {
        return $this->hasMany(DepartmentLeadership::class);
    }

    // Current department leadership
    public function currentLeadership(): HasOne
    {
        return $this->hasOne(DepartmentLeadership::class)
            ->where('status', 'active');
    }

    // Doctors' availability schedules in this department
    public function doctorAvailabilities(): HasMany
    {
        return $this->hasMany(DoctorAvailability::class);
    }

    // Department appointments
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    // Department closures and blocked periods
    public function appointmentBlocks(): HasMany
    {
        return $this->hasMany(AppointmentBlock::class);
    }
}
