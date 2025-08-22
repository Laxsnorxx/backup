<?php

namespace App\Filament\Resources\Fares\Schemas;
use App\Models\Route;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class FareForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('routes_id')
                ->label('Route')
                ->options(
                    Route::all()->mapWithKeys(function ($route) {
                        return [$route->id => $route->origin . ' -> ' . $route->destination];
                    })
                )
                ->required()
                ->searchable(),
                Select::make('passenger_type_id')
                    ->label('Passenger Type')
                    ->relationship('passengerType', 'name')
                    ->searchable() 
                    ->preload()  
                    ->required(),
                TextInput::make('fare')
                    ->label('Fare')
                    ->numeric()
                    ->required(),
            ]);
    }
}
