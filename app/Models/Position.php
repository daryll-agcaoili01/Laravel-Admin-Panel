<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Position extends Model
{
    //
    public function poll(): BelongsTo
{
    return $this->belongsTo(Poll::class);
}

public function candidates(): HasMany
{
    return $this->hasMany(Candidate::class);
}

public function votes(): HasMany
{
    return $this->hasMany(Vote::class);
}
}
