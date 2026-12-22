<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Set extends Model
{
    protected $fillable = [
        'tcgdex_id',
        'series_id',
        'name',
        'release_date',
        'official_card_count',
        'total_card_count',
        'logo_url',
        'symbol_url',
    ];

    public function Series(): BelongsTo {
        return $this->belongsTo(Series::class);
    }
}
