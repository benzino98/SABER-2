<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'mda_id',
        'name',
        'email',
        'phone',
        'job_title',
        'password',
        'is_active',
        'mfa_enabled',
        'mfa_secret',
        'last_login_at',
        'is_demo_record',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'mfa_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'mfa_enabled' => 'boolean',
            'mfa_secret' => 'encrypted',
            'last_login_at' => 'datetime',
            'is_demo_record' => 'boolean',
        ];
    }

    public function mda(): BelongsTo
    {
        return $this->belongsTo(Mda::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function hasRole(string $roleName): bool
    {
        return $this->roles->contains('name', $roleName);
    }

    /**
     * @param  array<int, string>  $roleNames
     */
    public function hasAnyRole(array $roleNames): bool
    {
        return $this->roles->whereIn('name', $roleNames)->isNotEmpty();
    }

    public function hasPermission(string $permissionName): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        $this->loadMissing('roles.permissions');

        return $this->roles->contains(
            fn (Role $role) => $role->permissions->contains('name', $permissionName)
        );
    }

    public function isPrivileged(): bool
    {
        $this->loadMissing('roles');

        return $this->roles->contains('is_privileged', true);
    }

    public function belongsToMda(?int $mdaId): bool
    {
        return $mdaId !== null && $this->mda_id === $mdaId;
    }
}
