<?php

namespace App\Filament\Resources\Discounts\Pages;

use App\Filament\Resources\Discounts\DiscountResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
class ListDiscounts extends ListRecords
{
    protected static string $resource = DiscountResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

    //   Action::make('addPassenger')
    //         ->label('Add Passenger Type')
    //         ->icon('heroicon-o-user-plus')
    //         ->color('success')
    //         ->form([
    //             TextInput::make('name')->required(),
    //         ])
    //         ->action(function (array $data) {
    //             PassengerType::create($data);
    //             Notification::make()
    //                 ->title('Passenger Added')
    //                 ->success()
    //                 ->send();
    //         }),