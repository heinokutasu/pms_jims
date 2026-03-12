<?php

namespace Database\Seeders;

use App\Models\{User, RoomType, Room, Guest, Booking, Payment};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name'     => 'Hein',
            'email'    => 'admin@admin.com',
            'password' => Hash::make('admin123'),
            'role'     => 'super_admin',
        ]);

        User::create([
            'name'     => 'Cun Ji',
            'email'    => 'cunji@jimsresidence.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Adelina',
            'email'    => 'adelin@eksainternational.com',
            'password' => Hash::make('password'),
            'role'     => 'finance',
        ]);
    }
}
