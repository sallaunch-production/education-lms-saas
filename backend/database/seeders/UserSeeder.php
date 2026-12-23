<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'AdminBule',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $admin->assignRole('admin');

        $teacher = User::create([
            'name' => 'Jokowi Teacher',
            'email' => 'teacher@example.com',
            'password' => Hash::make('password'),
        ]);

        $teacher->assignRole('teacher');

        $student = User::create([
            'name' => 'Agus',
            'email' => 'student@example.com',
            'password' => Hash::make('password'),
        ]);

        $student->assignRole('student');
    }
}
