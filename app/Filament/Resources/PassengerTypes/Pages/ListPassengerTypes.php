<?php

namespace App\Filament\Resources\PassengerTypes\Pages;

use App\Filament\Resources\PassengerTypes\PassengerTypeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPassengerTypes extends ListRecords
{
    protected static string $resource = PassengerTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
