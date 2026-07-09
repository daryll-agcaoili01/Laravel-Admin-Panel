<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class SurveyAnswers extends Model
{
    //
    public function question(): BelongsTo
{
    return $this->belongsTo(SurveyQuestion::class, 'survey_question_id');
}

public function option(): BelongsTo
{
    return $this->belongsTo(SurveyOptions::class, 'survey_option_id');
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
}
