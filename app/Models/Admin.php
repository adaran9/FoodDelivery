<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\DB;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * Guard for authentication.
     *
     * @var string
     */
    protected $guard = 'admin';

    /**
     * Guard name for Spatie Permissions.
     *
     * @var string
     */
    protected $guard_name = 'admin';

    /**
     * Mass assignable attributes.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Attributes to be hidden from serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts for specific attributes.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Retrieve permission groups.
     *
     * @return \Illuminate\Support\Collection
     */
    public static function getpermissionGroups()
    {
        return DB::table('permissions')
            ->select('group_name')
            ->groupBy('group_name')
            ->get();
    }

    /**
     * Retrieve permissions by group name.
     *
     * @param string $group_name
     * @return \Illuminate\Support\Collection
     */
    public static function getpermissionByGroupName(string $group_name)
    {
        return DB::table('permissions')
            ->select('name', 'id')
            ->where('group_name', $group_name)
            ->get();
    }

    /**
     * Check if a role has all specified permissions.
     *
     * @param mixed $role
     * @param \Illuminate\Support\Collection $permissions
     * @return bool
     */
    public static function roleHasPermissions($role, $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$role->hasPermissionTo($permission->name)) {
                return false;
            }
        }
        return true;
    }
}
