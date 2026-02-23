<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BichoAnimal;

class BichoController extends Controller
{
    public function animals()
    {
        $animals = BichoAnimal::where('enabled', true)->orderBy('id')->get();
        return response()->json($animals);
    }
}
