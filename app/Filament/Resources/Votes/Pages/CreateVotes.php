<?php

namespace App\Filament\Resources\Votes\Pages;

use App\Filament\Resources\Votes\VotesResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVotes extends CreateRecord
{
    protected static string $resource = VotesResource::class;
}
