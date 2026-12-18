<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'adminjarakmenara@gmail.com'],
            [
                'name' => 'Admin Jarak Menara',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
        $this->call([
            PlaceSeeder::class,
            FiberOpticSeeder::class,
        ]);
    }
}
