<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'staff_category',
        'ippis_number',
        'lcm_number',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'reviewed_at' => 'datetime',
        ];
    }

    // Staff roles
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')
            ->withPivot('assigned_by', 'assigned_at');
    }

    // Staff departments
    public function departments(): BelongsToMany
    {
        return $this->belongsToMany(Department::class, 'department_user')
            ->withPivot('is_primary', 'assigned_at');
    }

    // Staff units
    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'unit_user')
            ->withPivot('is_primary', 'assigned_by', 'assigned_at');
    }

    // HOD appointment history
    public function departmentLeaderships(): HasMany
    {
        return $this->hasMany(DepartmentLeadership::class);
    }

    // Unit Head appointment history
    public function unitLeaderships(): HasMany
    {
        return $this->hasMany(UnitLeadership::class);
    }

    // Super Administrator who reviewed this staff account
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Staff accounts reviewed by this administrator
    public function reviewedUsers(): HasMany
    {
        return $this->hasMany(User::class, 'reviewed_by');
    }

    // Doctor's working schedules
    public function doctorAvailabilities(): HasMany
    {
        return $this->hasMany(DoctorAvailability::class, 'doctor_id');
    }

    // Appointments assigned to this doctor
    public function appointmentsAsDoctor(): HasMany
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    // Appointments booked by this staff member
    public function appointmentsBooked(): HasMany
    {
        return $this->hasMany(Appointment::class, 'booked_by');
    }

    // Appointments confirmed by this staff member
    public function appointmentsConfirmed(): HasMany
    {
        return $this->hasMany(Appointment::class, 'confirmed_by');
    }

    // Appointments referred by this doctor
    public function appointmentsReferred(): HasMany
    {
        return $this->hasMany(Appointment::class, 'referred_by');
    }

    // Doctor's unavailable periods and leave records
    public function appointmentBlocks(): HasMany
    {
        return $this->hasMany(AppointmentBlock::class, 'doctor_id');
    }

    // Check whether an account is awaiting approval
    public function isPendingApproval(): bool
    {
        return $this->approval_status === 'pending';
    }

    // Check whether an account has been approved
    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    // Check whether staff has a particular role
    
/**
 * Check whether this account is approved and active.
 */
public function isEligibleForAccess(): bool
{
    return $this->is_active === true
        && $this->approval_status === 'approved';
}

/**
 * Check whether a role is assigned, regardless of its active status.
 *
 * This is useful for administrative protection and account management.
 */
public function hasAssignedRole(string $role): bool
{
    return $this->roles()
        ->where('roles.slug', $role)
        ->exists();
}

/**
 * Check whether staff has an active role.
 */
public function hasRole(string $role): bool
{
    if (!$this->isEligibleForAccess()) {
        return false;
    }

    return $this->roles()
        ->where('roles.slug', $role)
        ->where('roles.is_active', true)
        ->exists();
}

/**
 * Check whether staff has a permission through an active role.
 */
public function hasPermission(string $permission): bool
{
    if (!$this->isEligibleForAccess()) {
        return false;
    }

    return $this->roles()
        ->where('roles.is_active', true)
        ->whereHas('permissions', function ($query) use ($permission) {
            $query->where('permissions.slug', $permission);
        })
        ->exists();
}

}
