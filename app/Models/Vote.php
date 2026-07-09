<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Vote extends Model
{
    //
    public function poll(): BelongsTo
{
    return $this->belongsTo(Poll::class);
}

public function position(): BelongsTo
{
    return $this->belongsTo(Position::class);
}

public function candidate(): BelongsTo
{
    return $this->belongsTo(Candidate::class);
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
}
