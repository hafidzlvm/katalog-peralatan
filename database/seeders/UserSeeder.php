<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun uji untuk penilaian: satu admin (CRUD penuh) dan satu viewer (hanya lihat).
     *
     * @var array<string, array{role: string, name: string}>
     */
    private const array ACCOUNTS = [
        'admin@tes.test' => ['role' => User::ROLE_ADMIN, 'name' => 'Admin Tes'],
        'viewer@tes.test' => ['role' => User::ROLE_VIEWER, 'name' => 'Viewer Tes'],
    ];

    public function run(): void
    {
        foreach (self::ACCOUNTS as $email => $data) {
            User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $data['name'],
                    'password' => 'password',
                    'role' => $data['role'],
                ],
            );
        }
    }
}
