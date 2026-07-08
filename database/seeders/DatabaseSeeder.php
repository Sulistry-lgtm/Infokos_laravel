<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Facility;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Superadmin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@infokos.com',
            'password' => Hash::make('password123'),
            'role' => 'superadmin',
            'status' => 'active',
        ]);

        // Basic Facilities (Disabled since there is no migration yet)
        // $facilities = ['Wi-Fi', 'AC', 'Kamar Mandi Dalam', 'Kasur', 'Lemari', 'Meja Belajar', 'Dapur Bersama', 'Parkir Motor', 'Parkir Mobil'];
        // foreach ($facilities as $facility) {
        //     Facility::create(['name' => $facility]);
        // }
    }
}
