<?php

namespace Database\Seeders;

use App\Models\User;
// use App\Models\Review;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Make a user to ReviewSeeder can find it
        User::create([
            'name' => 'Test User',
            'email' => 'client@example.com',
            'password' => Hash::make('123456')
        ]);
    }   
}
