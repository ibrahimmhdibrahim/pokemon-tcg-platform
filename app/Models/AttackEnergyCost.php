<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttackEnergyCost extends Model {

    protected $fillable = [
        'attack_id',
        'energy_type',
        'amount',
    ];

    public function attack(): BelongsTo {
        return $this->belongsTo(Attack::class);
    }
}
