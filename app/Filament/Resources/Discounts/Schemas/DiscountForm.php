<?php

namespace App\Filament\Resources\Discounts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class DiscountForm
{
    public static function configure(Schema $schema): Schema
    {
       return $schema
        ->components([
            Select::make('passenger_type_id')
                ->label('Passenger Type')
                ->relationship('passengerType', 'name')
                ->searchable() // optional: para pwede gihapon mag search
                ->preload()    // ✨ automatic i-load tanan records sa select
                ->required(),

            TextInput::make('percent')
                ->label('Discount Percent')
                ->numeric()
                ->required(),
        ]);
    }
}