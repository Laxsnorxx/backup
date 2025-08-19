<?php

namespace App\Filament\Resources\PassengerTypes;

use App\Filament\Resources\PassengerTypes\Pages\CreatePassengerType;
use App\Filament\Resources\PassengerTypes\Pages\EditPassengerType;
use App\Filament\Resources\PassengerTypes\Pages\ListPassengerTypes;
use App\Filament\Resources\PassengerTypes\Pages\ViewPassengerType;
use App\Filament\Resources\PassengerTypes\Schemas\PassengerTypeForm;
use App\Filament\Resources\PassengerTypes\Schemas\PassengerTypeInfolist;
use App\Filament\Resources\PassengerTypes\Tables\PassengerTypesTable;
use App\Models\PassengerType;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PassengerTypeResource extends Resource
{
    protected static ?string $model = PassengerType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PassengerTypeForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PassengerTypeInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PassengerTypesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPassengerTypes::route('/'),
            'create' => CreatePassengerType::route('/create'),
            'view' => ViewPassengerType::route('/{record}'),
            'edit' => EditPassengerType::route('/{record}/edit'),
        ];
    }
}
