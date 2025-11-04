<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            UserSeeder::class,    // 1º - Cria os usuários (a base de tudo)
            ProductSeeder::class, // 2º - Cria os produtos
            ReviewSeeder::class,  // 3º - Finalmente, cria as avaliações, que dependem dos outros dois
        ]);

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(AdminsTableSeeder::class);

        // $this->call([
        //     AdminsTableSeeder::class,
        //     CategoryTableSeeder::class,
        //     ColorTableSeeder::class,
        //     ProductsTableSeeder::class,
        //     ProductsAttributesTableSeeder::class,
        //     BrandsTableSeeder::class,
        //     BannersTableSeeder::class,
        //     FiltersTableSeeder::class,
        //     CouponSeeder::class,
        //     CurrenctTableSeeder::class,
        //     ReviewSeeder::class,
        //     // ProductFilterValuesSeeder::class,
        // ]);
    }
}
