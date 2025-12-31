<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Buat user default untuk testing
        User::factory()->create([
            'name' => 'Admin BTS',
            'email' => 'admin@bts.test',
        ]);

        // Jalankan seeder untuk wilayah
        $this->call([
            AdministrativeRegionSeeder::class,
        ]);
    }
}