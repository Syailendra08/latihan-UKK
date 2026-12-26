<?php

namespace Database\Seeders;

use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
     {
        User::updateOrCreate(
            ['email' => 'admin@inventaalat.test'],
            [
                'name' => 'Administrator',
                'nis_nip' => 'ADM001',
                'email' => 'admin@inventaalat.test',
                'department' => 'Administrasi',
                'role' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
