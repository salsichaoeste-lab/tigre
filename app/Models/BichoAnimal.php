<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BichoAnimal extends Model
{
    protected $fillable = ['name','code','thumbnail','meta','enabled'];

    protected $casts = [
        'meta' => 'array',
        'enabled' => 'boolean',
    ];
}
