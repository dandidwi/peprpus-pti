<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Administrator', 'email' => 'admin@perpus.test', 'role' => 'admin', 'member_code' => null],
            ['name' => 'Pustakawan Satu', 'email' => 'pustakawan1@perpus.test', 'role' => 'pustakawan', 'member_code' => null],
            ['name' => 'Pustakawan Dua', 'email' => 'pustakawan2@perpus.test', 'role' => 'pustakawan', 'member_code' => null],
            ['name' => 'Anggota Satu', 'email' => 'anggota1@perpus.test', 'role' => 'anggota', 'member_code' => 'AGT-001'],
            ['name' => 'Anggota Dua', 'email' => 'anggota2@perpus.test', 'role' => 'anggota', 'member_code' => 'AGT-002'],
            ['name' => 'Anggota Tiga', 'email' => 'anggota3@perpus.test', 'role' => 'anggota', 'member_code' => 'AGT-003'],
            ['name' => 'Anggota Empat', 'email' => 'anggota4@perpus.test', 'role' => 'anggota', 'member_code' => 'AGT-004'],
            ['name' => 'Anggota Lima', 'email' => 'anggota5@perpus.test', 'role' => 'anggota', 'member_code' => 'AGT-005'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'password' => 'password123',   // cast 'hashed' otomatis hash
                    'phone' => '08' . rand(1000000000, 9999999999),
                    'address' => 'Jl. Contoh No. ' . rand(1, 100) . ', Bandung',
                    'is_active' => true,
                ])
            );
        }
    }
}