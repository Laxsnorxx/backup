<?php

namespace App\Filament\Resources\PassengerTypes\Pages;

use App\Filament\Resources\PassengerTypes\PassengerTypeResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditPassengerType extends EditRecord
{
    protected static string $resource = PassengerTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
