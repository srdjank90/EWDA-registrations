<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('translations')->insert([
            ['locale' => 'en', 'key' => 'welcome', 'value' => 'Welcome'],
            ['locale' => 'sr', 'key' => 'welcome', 'value' => 'Dobrodošli'],
        ]);
    }
}
