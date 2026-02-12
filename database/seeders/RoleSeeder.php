<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create backend user
        $role = Role::create([
            'name' => 'Developer',
            'description' => 'Main role for system',
        ]);

        $permissions = Permission::all()->pluck('id');
        $role->permissions()->sync($permissions);
    }
}
