<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function attacks(): HasMany {
        return $this->hasMany(Attack::class);
    }

    public function abilities(): HasMany {
        return $this->hasMany(Ability::class);
    }
}
