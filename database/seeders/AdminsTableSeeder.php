<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Hash;

class AdminsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('admin123'); 
        $admin = new Admin();
        $admin->name = 'Wagner';
        $admin->role = 'admin';
        $admin->mobile = '7592605555';
        $admin->email = 'wagner@coude.com';
        $admin->password = $password;
        $admin->status = 1;
        $admin->save();

    }
       
}
