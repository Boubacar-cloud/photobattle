<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = [
        'user_id',
        'image',
        'votes',
        'score',
        'votes_won',
        'votes_lost'
    ];

    // 👤 relation user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🗳 votes reçus
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}