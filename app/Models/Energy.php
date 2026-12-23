<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Energy extends Model {

    protected $fillable = [
        'card_id',
        'energy_type',
        'effect',
    ];

    public function card(): BelongsTo {
        return $this->belongsTo(Card::class);
    }
}
