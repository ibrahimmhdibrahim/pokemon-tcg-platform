<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trainer extends Model {
    protected $fillable = [
        'card_id',
        'trainer_type',
        'effect',
    ];

    public function card(): BelongsTo {
        return $this->belongsTo(Card::class);
    }
}
