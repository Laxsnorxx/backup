<?php

namespace App\Filament\Resources\Discounts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms;
use App\Models\Discount;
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
                ->searchable() 
                ->preload()  
                ->required(),
              TextInput::make('percent')
                ->label('Discount Percent')
                ->numeric()
                ->required()
                ->suffix('%'),
               
        ]);
    }
}