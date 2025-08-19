<?php

namespace App\Filament\Resources\PassengerTypes\Schemas;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Schemas\Schema;

class PassengerTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Forms\Components\TextInput::make('name')
                ->label('Name')
                ->required()
                ->maxLength(255),
            ]);
    }
}
