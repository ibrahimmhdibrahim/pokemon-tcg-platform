<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ability extends Model {

    protected $fillable = [
        'pokemon_id',
        'name',
        'effect',
    ];

    public function pokemon(): BelongsTo {
        return $this->belongsTo(Pokemon::class);
    }
}
