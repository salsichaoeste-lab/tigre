<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = ['code','name','provider','thumbnail','meta','enabled'];

    protected $casts = [
        'meta' => 'array',
        'enabled' => 'boolean',
    ];
}
