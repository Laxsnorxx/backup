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
                Select::make('routes_id')
                    ->label('Route')
                    ->relationship('route', 'origin') 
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