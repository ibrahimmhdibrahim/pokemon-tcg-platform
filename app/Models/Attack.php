<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attack extends Model {
    protected $fillable = [
        'pokemon_id',
        'name',
        'damage',
        'effect',
    ];

    public function pokemon(): BelongsTo {
        return $this->belongsTo(Pokemon::class);
    }

    public function energyCosts(): HasMany {
        return $this->hasMany(AttackEnergyCost::class);
    }
}
