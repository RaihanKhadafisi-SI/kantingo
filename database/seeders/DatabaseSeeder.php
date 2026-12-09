<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kantingo.test'],
            [
                'name' => 'Admin Kantin Go',
                'no_hp' => '081234567890',
                'role' => 'admin',
                'password' => 'password',
            ]
        );

        User::updateOrCreate(
            ['email' => 'penjual@kantingo.test'],
            [
                'name' => 'Bu Rina (Penjual)',
                'no_hp' => '081234567891',
                'role' => 'penjual',
                'password' => 'password',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembeli@kantingo.test'],
            [
                'name' => 'Raihan (Pembeli)',
                'no_hp' => '081234567892',
                'role' => 'pembeli',
                'password' => 'password',
            ]
        );

        $penjualTambahan = [
            ['name' => 'ante pink', 'email' => 'ante-pink@kantingo.test'],
            ['name' => 'kantin Nazif', 'email' => 'kantin-nazif@kantingo.test'],
            ['name' => 'Kantin Bg Joe Geprek', 'email' => 'kantin-bg-joe-geprek@kantingo.test'],
            ['name' => 'Kantin Kantin Mie Padeh Tiara', 'email' => 'kantin-kantin-mie-padeh-tiara@kantingo.test'],
            ['name' => 'Kantin Vega', 'email' => 'kantin-vega@kantingo.test'],
            ['name' => 'Kantin Mama Gilang', 'email' => 'kantin-mama-gilang@kantingo.test'],
        ];

        foreach ($penjualTambahan as $penjual) {
            User::updateOrCreate(
                ['email' => $penjual['email']],
                [
                    'name' => $penjual['name'],
                    'role' => 'penjual',
                    'password' => 'password',
                ]
            );
        }
    }
}
