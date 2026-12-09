<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_requested_sellers_are_seeded_idempotently(): void
    {
        $penjuals = [
            ['name' => 'ante pink', 'email' => 'ante-pink@kantingo.test'],
            ['name' => 'kantin Nazif', 'email' => 'kantin-nazif@kantingo.test'],
            ['name' => 'Kantin Bg Joe Geprek', 'email' => 'kantin-bg-joe-geprek@kantingo.test'],
            ['name' => 'Kantin Kantin Mie Padeh Tiara', 'email' => 'kantin-kantin-mie-padeh-tiara@kantingo.test'],
            ['name' => 'Kantin Vega', 'email' => 'kantin-vega@kantingo.test'],
            ['name' => 'Kantin Mama Gilang', 'email' => 'kantin-mama-gilang@kantingo.test'],
        ];

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        foreach ($penjuals as $penjual) {
            $this->assertDatabaseHas('users', [
                'name' => $penjual['name'],
                'email' => $penjual['email'],
                'role' => 'penjual',
            ]);
        }

        $this->assertDatabaseCount('users', 9);
    }
}
