<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Compte local pour le cours. Le cast hashed du modèle User hache le mot de passe.
        User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Compte de démonstration', 'password' => 'password'],
        );

        $this->call(CatalogueSeeder::class);
    }
}
