<?php

namespace App\Filament\Resources\Routes\Schemas;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Schemas\Schema;

class RouteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Forms\Components\TextInput::make('origin')
                ->label('Origin')
                ->required()
                ->maxLength(255),

                 Forms\Components\TextInput::make('destination')
                ->label('Destination')
                ->required()
            ]);
    }
}
