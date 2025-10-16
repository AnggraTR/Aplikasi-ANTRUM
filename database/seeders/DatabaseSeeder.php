<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Tambahkan seeder untuk Antrian Lobi
        $this->call([
            LobiServiceSeeder::class,
            LoketSeeder::class,
            QueueSeeder::class,
            PoliklinikBpjsSeeder::class,
        ]);
    }
}
