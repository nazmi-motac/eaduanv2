<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Fixed admin account
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@eaduan.test',
            'password' => bcrypt('password'),
        ]);

        // Random dummy users
        User::factory(20)->create();

        $this->call(ComplaintSeeder::class);
    }
}
