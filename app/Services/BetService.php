<?php

namespace App\Services;

use App\Models\Bet;

class BetService
{
    public function place(array $data)
    {
        return Bet::create($data);
    }
}
