<?php

namespace App\Filament\Resources\PassengerTypes\Pages;

use App\Filament\Resources\PassengerTypes\PassengerTypeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPassengerType extends ViewRecord
{
    protected static string $resource = PassengerTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
