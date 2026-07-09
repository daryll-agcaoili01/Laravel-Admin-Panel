<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class RespondentGroup extends Model
{
    //
    public function pollRespondents(): HasMany
{
    return $this->hasMany(CreatePollRespondents::class);
}
}
