<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Library Administrator', 'role' => 'admin', 'password' => Hash::make('password')]
        );

        User::firstOrCreate(
            ['email' => 'staff@example.com'],
            ['name' => 'Library Staff', 'role' => 'staff', 'password' => Hash::make('password')]
        );

        $this->call([CategorySeeder::class, BookSeeder::class]);
    }
}
