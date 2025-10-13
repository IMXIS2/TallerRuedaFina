<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Quotation;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        // Usuario normal
        $user = User::factory()->create([
            'name' => 'Usuario Demo',
            'email' => 'user@example.com',
            'role' => 'user',
            'password' => bcrypt('password'),
        ]);

        // Vehículos para usuario normal
        $vehicles = Vehicle::factory()->count(2)->create([
            'user_id' => $user->id,
        ]);

        // Cotizaciones para esos vehículos
        foreach ($vehicles as $v) {
            Quotation::factory()->count(3)->create([
                'user_id' => $user->id,
                'vehicle_id' => $v->id,
            ]);
        }
    }
}
