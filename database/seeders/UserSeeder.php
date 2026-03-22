<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    protected $usersDefault;

    public function __construct()
    {
        $this->usersDefault = [
            [
                'name' => 'SuperAdmin Test',
                'email' => 'super_admin@test.es',
                'email_verified_at' => now(),
                'password' => Hash::make('87654321'),
                'remember_token' => Str::random(10),
                'role' => UserRole::SUPER_ADMIN,
            ],
            [
                'name' => 'Admin Test',
                'email' => 'admin@test.es',
                'email_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'remember_token' => Str::random(10),
                'role' => UserRole::ADMIN,
            ],
            [
                'name' => 'Editor Test',
                'email' => 'editor@test.es',
                'email_verified_at' => now(),
                'password' => Hash::make('oooooooo'),
                'remember_token' => Str::random(10),
                'role' => UserRole::EDITOR,
            ],
            [
                'name' => 'User Test',
                'email' => 'user@test.es',
                'email_verified_at' => now(),
                'password' => Hash::make('xxxxxxxx'),
                'remember_token' => Str::random(10),
                'role' => UserRole::BASIC,
            ],
        ];
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Datos fijos...
        // uno por cada Role disponible (SUPER_ADMIN, ADMIN, EDITOR y BASIC)
        foreach ($this->usersDefault as $row) {
            User::create([
                'name' => $row['name'],
                'email' => $row['email'],
                'email_verified_at' => $row['email_verified_at'],
                'password' => $row['password'],
                'remember_token' => $row['remember_token'],
                'role' => $row['role'],
            ]);
        }

        // 3 BASIC aleatorios
        User::factory()->count(4)->create();
    }
}
