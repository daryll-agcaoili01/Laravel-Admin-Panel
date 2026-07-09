<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Respondents extends Model
{
    //
    public function poll(): BelongsTo
{
    return $this->belongsTo(Poll::class);
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

public function respondentGroup(): BelongsTo
{
    return $this->belongsTo(RespondentGroup::class);
}
}
