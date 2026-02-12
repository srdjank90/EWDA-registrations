<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create backend user
        $user = User::create([
            'name' => 'Srdjan Kordic',
            'email' => 'srdjank90@gmail.com',
            'password' => Hash::make('Lika1990!'),
            'backend' => true,
        ]);

        $user->roles()->sync([1]);
    }
}
