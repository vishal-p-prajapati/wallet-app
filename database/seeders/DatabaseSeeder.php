<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Vishal',
            'email' => 'vishal@gmail.com',
            'password' => 'Test@123',
            'wallet_amount' => 0,
        ]);

        User::factory()->create([
            'name' => 'Akshay',
            'email' => 'akshay@gmail.com',
            'password' => 'Test@123',
            'wallet_amount' => 0,
        ]);
    }
}
