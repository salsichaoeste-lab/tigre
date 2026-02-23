<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\BichoAnimal;

class GamesAndBichoSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            ['code' => 'pf_crash_01', 'name' => 'Aviator (Demo)', 'provider' => 'PlayFivers', 'thumbnail' => '/img/game-default.png'],
            ['code' => 'pf_slots_02', 'name' => 'Lucky Slots', 'provider' => 'PlayFivers', 'thumbnail' => '/img/game-default.png'],
            ['code' => 'pf_roulette_03', 'name' => 'Mini Roulette', 'provider' => 'PlayFivers', 'thumbnail' => '/img/game-default.png'],
        ];

        foreach ($games as $g) {
            Game::updateOrCreate(['code' => $g['code']], $g);
        }

        $animals = [
            ['name' => 'Avestruz', 'code' => '01'],
            ['name' => 'Águia', 'code' => '02'],
            ['name' => 'Burro', 'code' => '03'],
            ['name' => 'Borboleta', 'code' => '04'],
            ['name' => 'Cachorro', 'code' => '05'],
            ['name' => 'Cabra', 'code' => '06'],
            ['name' => 'Carneiro', 'code' => '07'],
            ['name' => 'Camelo', 'code' => '08'],
            ['name' => 'Cobra', 'code' => '09'],
            ['name' => 'Coelho', 'code' => '10'],
        ];

        foreach ($animals as $a) {
            BichoAnimal::updateOrCreate(['name' => $a['name']], $a);
        }
    }
}
