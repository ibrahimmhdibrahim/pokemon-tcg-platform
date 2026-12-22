<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pokemon extends Model {
    protected $fillable = [
        'card_id',
        'hp',
        'stage',
        'suffix',
        'evolves_from',
        'retreat_cost',
        'weakness_type',
        'weakness_modifier',
        'resistance_type',
        'resistance_modifier',
    ];

    public function card(): BelongsTo {
        return $this->belongsTo(Card::class);
    }

    public function types(): BelongsToMany {
        return $this->belongsToMany(Type::class, 'pokemon_types');
    }
}
