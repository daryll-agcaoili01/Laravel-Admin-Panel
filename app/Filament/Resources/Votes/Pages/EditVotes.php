<?php

namespace App\Filament\Resources\Votes\Pages;

use App\Filament\Resources\Votes\VotesResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVotes extends EditRecord
{
    protected static string $resource = VotesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
