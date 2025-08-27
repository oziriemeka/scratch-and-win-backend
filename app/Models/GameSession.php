<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class GameSession extends Model
{
    use HasFactory;


    public function scores()
    {
        return $this->hasMany(GameScore::class, 'id', 'game_session_id');
    }
}
