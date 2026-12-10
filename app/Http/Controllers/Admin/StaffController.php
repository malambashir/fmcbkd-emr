<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class StaffController extends Controller
{
    private function authorizeSuperAdmin(string $permission): User
    {
        $actor = auth()->user();

        abort_unless(
            $actor &&
            $actor->hasRole('super-administrator') &&
            $actor->hasPermission($permission),
            403,
            'Only an authorized Super Administrator can perform this operation.'
        );

        return $actor;
    }

   private function protectSuperAdminAccount(User $user): void
{
    abort_if(
        $user->hasAssignedRole('super-administrator'),
        403,
        'The Super Administrator account is protected from editing here.'
    );
}
    
/**
 * Generate and send a dedicated staff account activation invitation.
 */
private function sendStaffInvitation(User $user)
{
    try {
        $plainToken = Str::random(64);

        DB::table('staff_activation_tokens')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'token' => hash('sha256', $plainToken),
                'expires_at' => now()->addHours(24),
                'created_at' => now(),
            ]
        );

        $activationUrl = route('staff.activation.show', [
            'user' => $user->id,
            'token' => $plainToken,
        ]);

        $user->notify(
            new \App\Notifications\StaffActivationNotification(
                $activationUrl,
                $user->name,
                24
            )
        );

        return redirect()
            ->route('admin.staff.index')
            ->with(
                'success',
                'Account activation invitation successfully sent to ' .
                $user->email .
                '. The account will become active after the staff member creates a password.'
            );

    } catch (Throwable $exception) {

        Log::error('Staff activation invitation email failed.', [
            'user_id' => $user->id,
            'email' => $user->email,
            'error' => $exception->getMessage(),
        ]);

        return redirect()
            ->route('admin.staff.index')
            ->with(
                'warning',
                'The account is approved, but the activation invitation could not be delivered. Please use Resend Invitation after resolving the email issue.'
            );
    }
}

    public function index()
    {
        abort_unless(
            auth()->user()->hasPermission('users.view'),
            403
        );

        $staff = User::with([
            'roles',
            'departments',
            'reviewer',
        ])
            ->latest()
            ->paginate(15);

        $pendingCount = User::where(
            'approval_status',
            'pending'
        )->count();

        return view('admin.staff.index', compact(
            'staff',
            'pendingCount'
        ));
    }

    public function create()
    {
        $actor = auth()->user();

        abort_unless(
            $actor->hasPermission('users.create'),
            403
        );

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $units = Unit::where('is_active', true)
            ->orderBy('name')
            ->get();

        $canAssignRoles = $actor->hasRole('super-administrator')
            && $actor->hasPermission('users.assign-roles');

        $roles = $canAssignRoles
            ? Role::where('is_active', true)
                ->where('slug', '!=', 'super-administrator')
                ->orderBy('name')
                ->get()
            : collect();

        return view('admin.staff.create', compact(
            'departments',
            'units',
            'roles',
            'canAssignRoles'
        ));
    }

    public function store(Request $request)
    {
        $actor = auth()->user();

        abort_unless(
            $actor->hasPermission('users.create'),
            403
        );

        $canAssignRoles = $actor->hasRole('super-administrator')
            && $actor->hasPermission('users.assign-roles');

        if (!$canAssignRoles && $request->exists('role_ids')) {
            abort(403, 'You are not authorized to assign staff roles.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'staff_category' => [
                'required',
                Rule::in(['pnp', 'locum']),
            ],

            'ippis_number' => [
                'nullable',
                'required_if:staff_category,pnp',
                'prohibited_if:staff_category,locum',
                'string',
                'max:50',
                'unique:users,ippis_number',
            ],

            'lcm_number' => [
                'nullable',
                'required_if:staff_category,locum',
                'prohibited_if:staff_category,pnp',
                'string',
                'max:50',
                'unique:users,lcm_number',
            ],

            'department_id' => [
                'required',
                'integer',
                Rule::exists('departments', 'id')
                    ->where(fn ($query) =>
                        $query->where('is_active', true)
                    ),
            ],

            'unit_id' => [
                'nullable',
                'integer',
                Rule::exists('units', 'id')
                    ->where(fn ($query) => $query
                        ->where(
                            'department_id',
                            $request->input('department_id')
                        )
                        ->where('is_active', true)
                    ),
            ],

            'role_ids' => [
                Rule::requiredIf($canAssignRoles),
                'nullable',
                'array',
                'min:1',
            ],

            'role_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('roles', 'id')
                    ->where(fn ($query) => $query
                        ->where('is_active', true)
                        ->where('slug', '!=', 'super-administrator')
                    ),
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $actor,
            $canAssignRoles
        ) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Str::random(64),
                'staff_category' => $validated['staff_category'],
                'ippis_number' => $validated['ippis_number'] ?? null,
                'lcm_number' => $validated['lcm_number'] ?? null,
            ]);

            $user->is_active = false;
            $user->approval_status = 'pending';
            $user->reviewed_by = null;
            $user->reviewed_at = null;
            $user->rejection_reason = null;
            $user->save();

            $user->departments()->attach(
                $validated['department_id'],
                [
                    'is_primary' => true,
                    'assigned_at' => now(),
                ]
            );

            if (!empty($validated['unit_id'])) {
                $user->units()->attach(
                    $validated['unit_id'],
                    [
                        'is_primary' => true,
                        'assigned_by' => $actor->id,
                        'assigned_at' => now(),
                    ]
                );
            }

            if ($canAssignRoles && !empty($validated['role_ids'])) {
                $roleAssignments = [];

                foreach ($validated['role_ids'] as $roleId) {
                    $roleAssignments[$roleId] = [
                        'assigned_by' => $actor->id,
                        'assigned_at' => now(),
                    ];
                }

                $user->roles()->attach($roleAssignments);
            }
        });

        return redirect()
            ->route('admin.staff.index')
            ->with(
                'success',
                'Staff account registered successfully. It is awaiting Super Administrator approval.'
            );
    }

    public function approve(User $user)
    {
        $actor = $this->authorizeSuperAdmin('users.update');

        $this->protectSuperAdminAccount($user);

        abort_unless(
            $user->approval_status === 'pending',
            422,
            'Only pending accounts can be approved. For an already approved inactive account, use Resend Invitation.'
        );

        abort_unless(
            $user->roles()->where('roles.is_active', true)->exists(),
            422,
            'Assign an appropriate active staff role before approving this account.'
        );

        DB::transaction(function () use ($user, $actor) {
            $user->approval_status = 'approved';
            $user->reviewed_by = $actor->id;
            $user->reviewed_at = now();
            $user->rejection_reason = null;
            $user->is_active = false;
            $user->save();
        });

        // Approval is saved independently of email delivery.
        // A failed email can be retried using Resend Invitation.
        return $this->sendStaffInvitation($user);
    }

    /**
     * Resend password setup invitation to approved inactive staff.
     */
    public function resendInvitation(User $user)
    {
        $this->authorizeSuperAdmin('users.update');

        $this->protectSuperAdminAccount($user);

        abort_unless(
            $user->approval_status === 'approved' && !$user->is_active,
            422,
            'Invitation can only be resent to approved inactive staff accounts.'
        );

        abort_unless(
            $user->roles()->where('roles.is_active', true)->exists(),
            422,
            'Assign an appropriate active staff role before sending the invitation.'
        );

        return $this->sendStaffInvitation($user);
    }

    /**
 * Send a password reset link to an existing staff member.
 */
public function sendPasswordResetLink(User $user)
{
    $this->authorizeSuperAdmin('users.update');

    $this->protectSuperAdminAccount($user);

    abort_unless(
        $user->approval_status === 'approved' && $user->is_active,
        422,
        'Password reset is only available for approved and active staff accounts.'
    );

    try {

        $status = Password::sendResetLink([
            'email' => $user->email,
        ]);

        if ($status === Password::RESET_LINK_SENT) {

            Log::info('Staff password reset link sent.', [
                'user_id' => $user->id,
                'performed_by' => auth()->id(),
            ]);

            return redirect()
                ->route('admin.staff.index')
                ->with(
                    'success',
                    'Password reset link successfully sent to ' . $user->email
                );
        }

        return redirect()
            ->route('admin.staff.index')
            ->with(
                'warning',
                'Unable to send password reset link. ' . __($status)
            );

    } catch (Throwable $exception) {

        Log::error('Staff password reset email failed.', [
            'user_id' => $user->id,
            'performed_by' => auth()->id(),
            'error' => $exception->getMessage(),
        ]);

        return redirect()
            ->route('admin.staff.index')
            ->with(
                'error',
                'Password reset email could not be delivered. Please check the email configuration.'
            );
    }
}
    public function reject(Request $request, User $user)
    {
        $actor = $this->authorizeSuperAdmin('users.update');

        $this->protectSuperAdminAccount($user);

        abort_unless(
            in_array(
                $user->approval_status,
                ['pending', 'approved'],
                true
            ) && !$user->is_active,
            422,
            'Only pending or approved inactive accounts can be rejected.'
        );

        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $user->approval_status = 'rejected';
        $user->reviewed_by = $actor->id;
        $user->reviewed_at = now();
        $user->rejection_reason = $validated['rejection_reason'];
        $user->is_active = false;
        $user->save();

        return redirect()
            ->route('admin.staff.index')
            ->with(
                'success',
                'Staff account rejected successfully.'
            );
    }

    public function edit(User $user)
    {
        $actor = $this->authorizeSuperAdmin('users.update');

        $this->protectSuperAdminAccount($user);

        $user->load([
            'roles',
            'departments',
            'units',
        ]);

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        $units = Unit::where('is_active', true)
            ->orderBy('name')
            ->get();

        $canAssignRoles = $actor->hasPermission('users.assign-roles');

        $roles = $canAssignRoles
            ? Role::where('is_active', true)
                ->where('slug', '!=', 'super-administrator')
                ->orderBy('name')
                ->get()
            : collect();

        $primaryDepartment = $user->departments
            ->firstWhere('pivot.is_primary', true);

        $primaryUnit = $user->units
            ->firstWhere('pivot.is_primary', true);

        return view('admin.staff.edit', compact(
            'user',
            'departments',
            'units',
            'roles',
            'primaryDepartment',
            'primaryUnit',
            'canAssignRoles'
        ));
    }

    public function update(Request $request, User $user)
    {
        $actor = $this->authorizeSuperAdmin('users.update');

        $this->protectSuperAdminAccount($user);

        $canAssignRoles = $actor->hasPermission('users.assign-roles');

        if (!$canAssignRoles && $request->exists('role_ids')) {
            abort(403, 'You are not authorized to change staff roles.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'staff_category' => [
                'required',
                Rule::in(['pnp', 'locum']),
            ],

            'ippis_number' => [
                'nullable',
                'required_if:staff_category,pnp',
                'prohibited_if:staff_category,locum',
                'string',
                'max:50',
                Rule::unique('users', 'ippis_number')->ignore($user->id),
            ],

            'lcm_number' => [
                'nullable',
                'required_if:staff_category,locum',
                'prohibited_if:staff_category,pnp',
                'string',
                'max:50',
                Rule::unique('users', 'lcm_number')->ignore($user->id),
            ],

            'department_id' => [
                'required',
                'integer',
                Rule::exists('departments', 'id')
                    ->where(fn ($query) =>
                        $query->where('is_active', true)
                    ),
            ],

            'unit_id' => [
                'nullable',
                'integer',
                Rule::exists('units', 'id')
                    ->where(fn ($query) => $query
                        ->where(
                            'department_id',
                            $request->input('department_id')
                        )
                        ->where('is_active', true)
                    ),
            ],

            'role_ids' => [
                'sometimes',
                'nullable',
                'array',
            ],

            'role_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('roles', 'id')
                    ->where(fn ($query) => $query
                        ->where('is_active', true)
                        ->where('slug', '!=', 'super-administrator')
                    ),
            ],
        ]);

        DB::transaction(function () use (
            $user,
            $validated,
            $request,
            $actor,
            $canAssignRoles
        ) {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'staff_category' => $validated['staff_category'],
                'ippis_number' => $validated['ippis_number'] ?? null,
                'lcm_number' => $validated['lcm_number'] ?? null,
            ]);

            // Update primary department without removing other assignments.
            DB::table('department_user')
                ->where('user_id', $user->id)
                ->update([
                    'is_primary' => false,
                ]);

            $departmentExists = $user->departments()
                ->where(
                    'departments.id',
                    $validated['department_id']
                )
                ->exists();

            if ($departmentExists) {
                $user->departments()->updateExistingPivot(
                    $validated['department_id'],
                    [
                        'is_primary' => true,
                    ]
                );
            } else {
                $user->departments()->attach(
                    $validated['department_id'],
                    [
                        'is_primary' => true,
                        'assigned_at' => now(),
                    ]
                );
            }

            // Update primary unit only when a unit is selected.
            if (!empty($validated['unit_id'])) {
                DB::table('unit_user')
                    ->where('user_id', $user->id)
                    ->update([
                        'is_primary' => false,
                    ]);

                $unitExists = $user->units()
                    ->where(
                        'units.id',
                        $validated['unit_id']
                    )
                    ->exists();

                if ($unitExists) {
                    $user->units()->updateExistingPivot(
                        $validated['unit_id'],
                        [
                            'is_primary' => true,
                        ]
                    );
                } else {
                    $user->units()->attach(
                        $validated['unit_id'],
                        [
                            'is_primary' => true,
                            'assigned_by' => $actor->id,
                            'assigned_at' => now(),
                        ]
                    );
                }
            }

            // Reconcile roles only when the form explicitly submits them.
            if (
                $canAssignRoles &&
                $request->boolean('role_ids_present')
            ) {
                $requestedRoleIds = array_map(
                    'intval',
                    $validated['role_ids'] ?? []
                );

                $currentRoleIds = $user->roles()
                    ->pluck('roles.id')
                    ->map(fn ($id) => (int) $id)
                    ->all();

                $rolesToDetach = array_diff(
                    $currentRoleIds,
                    $requestedRoleIds
                );

                $rolesToAttach = array_diff(
                    $requestedRoleIds,
                    $currentRoleIds
                );

                if (!empty($rolesToDetach)) {
                    $user->roles()->detach($rolesToDetach);
                }

                foreach ($rolesToAttach as $roleId) {
                    $user->roles()->attach(
                        $roleId,
                        [
                            'assigned_by' => $actor->id,
                            'assigned_at' => now(),
                        ]
                    );
                }
            }
        });

        return redirect()
            ->route('admin.staff.index')
            ->with(
                'success',
                'Staff record updated successfully.'
            );
    }
}
