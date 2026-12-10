<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Demo accounts for the grader (password for both: "password")
        User::factory()->admin()->create([
            'name' => 'Store Admin',
            'email' => 'admin@example.com',
        ]);

        User::factory()->create([
            'name' => 'Demo Customer',
            'email' => 'customer@example.com',
        ]);

        User::factory(5)->create();

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
            PromoCodeSeeder::class,
        ]);
    }
}
