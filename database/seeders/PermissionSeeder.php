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
        DB::table('permissions')->insert([
            ['name' => 'user-view', 'description' => 'View Users'],
            ['name' => 'user-create', 'description' => 'Create users for system'],
            ['name' => 'user-edit', 'description' => 'Update user data in system'],
            ['name' => 'user-delete', 'description' => 'Remove users from system'],
            ['name' => 'permissions', 'description' => 'Manage Permissions'],
            ['name' => 'roles', 'description' => 'Manage Roles'],
            ['name' => 'registration-fees', 'description' => 'Manage Registration Fees'],
            ['name' => 'registrations-setup', 'description' => 'Manage Registration Setup'],
        ]);
    }
}
