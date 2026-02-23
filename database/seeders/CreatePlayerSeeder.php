<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreatePlayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'jogador@example.com';
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Jogador Demo',
                'password' => Hash::make('Senha@123'),
                'role' => 'player',
                'is_active' => true,
                'balance' => 5.00,
            ]
        );

        $this->command->info("Player created/updated: {$user->email} (id={$user->id})");
    }
}
