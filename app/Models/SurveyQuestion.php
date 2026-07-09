<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SurveyQuestion extends Model
{
    //
    public function poll(): BelongsTo
{
    return $this->belongsTo(Poll::class);
}

public function options(): HasMany
{
    return $this->hasMany(SurveyOptions::class);
}

public function answers(): HasMany
{
    return $this->hasMany(SurveyAnswers::class);
}
}
