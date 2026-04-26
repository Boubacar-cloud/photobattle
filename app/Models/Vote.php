<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $fillable = [
        'user_id',
        'photo1_id',
        'photo2_id',
        'winner_id',
    ];
}

    