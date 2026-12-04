<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get role IDs
        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
        $superAdminRoleId = DB::table('roles')->where('name', 'super_admin')->value('id');

        // Get permission IDs for view_facilities, view_equipment, view_resources
        $viewPermissionIds = DB::table('permissions')
            ->whereIn('name', ['view_facilities', 'view_equipment', 'view_resources'])
            ->pluck('id');

        // Remove these permissions from Admin role
        DB::table('permission_role')
            ->where('role_id', $adminRoleId)
            ->whereIn('permission_id', $viewPermissionIds)
            ->delete();

        // Remove these permissions from Super Admin role
        DB::table('permission_role')
            ->where('role_id', $superAdminRoleId)
            ->whereIn('permission_id', $viewPermissionIds)
            ->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Get role IDs
        $adminRoleId = DB::table('roles')->where('name', 'admin')->value('id');
        $superAdminRoleId = DB::table('roles')->where('name', 'super_admin')->value('id');

        // Get permission IDs for view_facilities, view_equipment, view_resources
        $viewPermissionIds = DB::table('permissions')
            ->whereIn('name', ['view_facilities', 'view_equipment', 'view_resources'])
            ->pluck('id');

        // Restore these permissions to Admin role
        foreach ($viewPermissionIds as $permissionId) {
            DB::table('permission_role')->insert([
                'permission_id' => $permissionId,
                'role_id' => $adminRoleId,
                'created_at' => now(),
            ]);
        }

        // Restore these permissions to Super Admin role
        foreach ($viewPermissionIds as $permissionId) {
            DB::table('permission_role')->insert([
                'permission_id' => $permissionId,
                'role_id' => $superAdminRoleId,
                'created_at' => now(),
            ]);
        }
    }
};
