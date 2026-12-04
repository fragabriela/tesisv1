<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $permission = Permission::firstOrCreate(['name' => 'ver seguimiento', 'guard_name' => 'web']);

        if ($role = Role::where('name', 'alumno')->where('guard_name', 'web')->first()) {
            $role->givePermissionTo($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        if (($role = Role::where('name', 'alumno')->where('guard_name', 'web')->first())
            && ($permission = Permission::where('name', 'ver seguimiento')->where('guard_name', 'web')->first())) {
            $role->revokePermissionTo($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
