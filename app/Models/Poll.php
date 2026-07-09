<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\CreatePollRespondents;
class Poll extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'status',
        'starts_at',
        'ends_at',
        'allow_multiple_votes',
        'show_live_results',
        'require_login',
        'created_by',
        'deleted_at',
        'is_archived'
    ];
    //
public function creator(): BelongsTo
{
    return $this->belongsTo(User::class, 'created_by');
}

public function positions(): HasMany
{
    return $this->hasMany(Position::class);
}

public function candidates(): HasMany
{
    return $this->hasMany(Candidate::class);
}

public function respondents(): HasMany
{
    return $this->hasMany(CreatePollRespondents::class);
}

public function votes(): HasMany
{
    return $this->hasMany(Vote::class);
}

public function surveyQuestions(): HasMany
{
    return $this->hasMany(SurveyQuestion::class);
}
}
