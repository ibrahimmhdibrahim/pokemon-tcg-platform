<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Card extends Model {
    protected $fillable = [
        'tcgdex_id',
        'set_id',
        'local_id',
        'name',
        'category',
        'rarity',
        'illustrator',
        'image_url',
        'regulation_mark',
        'description',
    ];

    public function set(): BelongsTo {
        return $this->belongsTo(Set::class);
    }

    public function trainer(): HasOne {
        return $this->hasOne(Trainer::class);
    }

    public function energy(): HasOne {
        return $this->hasOne(Energy::class);
    }
}
