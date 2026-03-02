<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'user-view', 'description' => 'View Users'],
            ['name' => 'user-create', 'description' => 'Create users for system'],
            ['name' => 'user-edit', 'description' => 'Update user data in system'],
            ['name' => 'user-delete', 'description' => 'Remove users from system'],
            ['name' => 'permissions', 'description' => 'Manage Permissions'],
            ['name' => 'roles', 'description' => 'Manage Roles'],
            ['name' => 'registration-fees', 'description' => 'Manage Registration Fees'],
            ['name' => 'registrations-setup', 'description' => 'Manage Registration Setup'],
            ['name' => 'registration-settings', 'description' => 'Manage registration settings'],
            ['name' => 'payment-methods', 'description' => 'Manage payment methods'],
            ['name' => 'manage-modules', 'description' => 'Manage application modules'],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $permission['name']],
                ['description' => $permission['description']]
            );
        }
    }
}
