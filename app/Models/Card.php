<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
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

    public function Set(): BelongsTo {
        return $this->belongsTo(Set::class);
    }
}
