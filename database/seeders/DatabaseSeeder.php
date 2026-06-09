<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       User::create([
            'name'     => 'Andre Admin KSP',
            'email'    => 'admin@koperasi.id', // Ini akan jadi email untuk login
            'password' => Hash::make('123'), // Password otomatis di-hash Bcrypt agar aman
        ]);
    }
}
