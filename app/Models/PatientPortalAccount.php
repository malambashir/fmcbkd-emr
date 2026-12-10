<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PatientPortalAccount extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'patient_id',
        'email',
        'password',
        'account_status',
        'email_verified_at',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    // Linked hospital patient record
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Appointments booked through this portal account
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    // Check whether the portal account is active
    public function isActive(): bool
    {
        return $this->account_status === 'active';
    }
}
