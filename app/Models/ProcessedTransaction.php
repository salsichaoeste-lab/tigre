<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcessedTransaction extends Model
{
    protected $fillable = ['txn_id','user_id','type','amount','payload'];

    protected $casts = ['amount' => 'decimal:2','payload' => 'array'];
}
